<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetails;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CashierController extends Controller
{

    public function index(Request $request)
    {
        // 1. Build the base query loading the payment relationship to optimize queries (Eager Loading)
        $query = Order::with('payment')->latest();

        // 2. Apply search filters if they are present in the request
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $filterBy = $request->input('filter_by', 'customer'); // Default to customer name

            if ($filterBy === 'id') {
                // Cleans up inputs like "#00042" to just look up ID "42"
                $cleanId = ltrim(str_replace('#', '', $keyword), '0');
                $query->where('id', $cleanId);
            } else {
                // Search by customer name
                $query->where('customer_name', 'LIKE', "%{$keyword}%");
            }
        }

        // 3. Paginate records (e.g., 10 records per page) and keep query strings intact
        $orders = $query->paginate(10);

        // 4. Return the cashier index view populated with the matching orders
        return view('cashiers.index', compact('orders'));
    }


    public function create()
    {
        $products = Product::all();
        return view('cashiers.create', compact('products'));
    }

    public function scanCreate()
    {
        $products = Product::where('quantity', '>', 0)->get(['id', 'item', 'price', 'quantity', 'barcode']);
        return view('cashiers.scan-create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'paid_amount' => 'required|numeric|min:0.01',
            'paid_method' => 'required|string',
            'products' => 'required|array|min:1',
        ]);

        DB::beginTransaction();

        try {

            $grandTotal = 0;
            foreach ($request->products as $item) {

                if (empty($item['product_id'])) {
                    throw new \Exception('Please select a product.');
                }

                if ($item['quantity'] <= 0) {
                    throw new \Exception('Quantity must be greater than zero.');
                }

                $subtotal = $item['quantity'] * $item['unit_price'];

                $amount = $subtotal - (
                    $subtotal * (($item['discount'] ?? 0) / 100)
                );

                $grandTotal += $amount;
            }

            if ($request->paid_amount < $grandTotal) {
                throw new \Exception('Paid amount is less than order total.');
            }

            $order = Order::create([
                'fullname'    => $request->fullname ?? 'Guest',
                'address' => $request->address ?? 'Anywhere',
                'total_amount'     => $grandTotal,
                'created_by' => auth()->id() ?? 1,
                'updated_by' => auth()->id() ?? 1,
            ]);


            foreach ($request->products as $item) {

                $product = Product::findOrFail($item['product_id']);

                if ($product->quantity < $item['quantity']) {
                    throw new \Exception($product->item . ' stock is insufficient.');
                }

                $subtotal = $item['quantity'] * $item['unit_price'];

                $amount = $subtotal - (
                    $subtotal * (($item['discount'] ?? 0) / 100)
                );

                OrderDetails::create([
                    'order_id'    => $order->id,
                    'product_id'  => $product->id,
                    'quantity'    => $item['quantity'],
                    'unit_price'  => $item['unit_price'],
                    'discount'    => $item['discount'] ?? 0,
                    'amount'      => $amount,
                    'created_by' => auth()->id() ?? 1,
                    'updated_by' => auth()->id() ?? 1,
                ]);

                $product->decrement('quantity', $item['quantity']);
            }

            Payment::create([
                'order_id'            => $order->id,
                'paid_amount'         => $request->paid_amount,
                'balance'             => $request->paid_amount - $grandTotal,
                'pay_method'          => $request->paid_method,
                'user_id'             => auth()->id() ?? 1,
                'transaction_date'    => now(),
                'transaction_amount'  => $grandTotal,
                'created_by' => auth()->id() ?? 1,
                'updated_by' => auth()->id() ?? 1,
            ]);

            DB::commit();

            // return redirect()
            //     ->route('cashiers.index')
            //     ->with('success', 'Order created successfully.');

            return redirect()->route('cashiers.edit', $order->id)->with('success', 'Order created successfully.');
        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function edit(int $id)
    {
        // Find the order and eager load relationships to prevent N+1 queries
        $order = Order::findOrFail($id); // Using findOrFail is safer in case an invalid ID is passed
        $order->load(['orderDetails', 'payment']);

        // Fetch all active products to populate the dropdowns
        $products = Product::orderBy('item', 'asc')->get();

        return view('cashiers.edit', compact('order', 'products'));
    }

    /**
     * Update the specified sale order in storage.
     */
    public function update(Request $request, int $id)
    {
        $order = Order::findOrFail($id);
        // 1. Validate incoming data structure
        $request->validate([
            'fullname'              => 'nullable|string|max:255',
            'address'               => 'nullable|string|max:500',
            'paid_method'           => 'required|string|in:Cash,Bank Transfer,Credit Card',
            'paid_amount'           => 'required|numeric|min:0',
            'products'              => 'required|array|min:1',
        ]);

        DB::beginTransaction();

        try {
            // 2. RESTORE OLD STOCK: Return the items from the original order details back to inventory
            foreach ($order->orderDetails as $oldDetail) {
                $product = Product::find($oldDetail->product_id);
                if ($product) {
                    $product->increment('quantity', $oldDetail->quantity);
                }
            }

            $grandTotal = 0;

            // 3. CHECK NEW STOCK AVAILABILITY & CALCULATE TOTALS
            foreach ($request->products as $item) {
                $product = Product::findOrFail($item['product_id']);

                // Verify if there is enough stock available now that old stock is returned
                if ($product->quantity < $item['quantity']) {
                    throw new \Exception("{$product->item} stock is insufficient. Only {$product->quantity} available.");
                }

                $subtotal = $item['quantity'] * $item['unit_price'];
                $amount = $subtotal - ($subtotal * (($item['discount'] ?? 0) / 100));

                $grandTotal += $amount;
            }

            // 4. VERIFY PAYMENT COVERAGE
            if ($request->paid_amount < $grandTotal) {
                throw new \Exception('Paid amount is less than updated order total.');
            }

            // 5. UPDATE PARENT ORDER
            $order->update([
                'fullname'    => $request->fullname ?? 'Guest',
                'address' => $request->address ?? 'Anywhere',
                'total_amount'     => $grandTotal,
                'updated_by'       => auth()->id() ?? 1,
            ]);

            // 6. REBUILD ORDER DETAILS: Delete old ones and write new ones
            $order->orderDetails()->delete();

            foreach ($request->products as $item) {

                $product = Product::findOrFail($item['product_id']);

                if ($product->quantity < $item['quantity']) {
                    throw new \Exception($product->item . ' stock is insufficient.');
                }

                $subtotal = $item['quantity'] * $item['unit_price'];

                $amount = $subtotal - (
                    $subtotal * (($item['discount'] ?? 0) / 100)
                );

                OrderDetails::create([
                    'order_id'    => $order->id,
                    'product_id'  => $product->id,
                    'quantity'    => $item['quantity'],
                    'unit_price'  => $item['unit_price'],
                    'discount'    => $item['discount'] ?? 0,
                    'amount'      => $amount,
                    'created_by' => auth()->id() ?? 1,
                    'updated_by' => auth()->id() ?? 1,
                ]);

                $product->decrement('quantity', $item['quantity']);
            }

            // 7. UPDATE OR CREATE PAYMENT RECORD
            Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'paid_amount'        => $request->paid_amount,
                    'balance'            => $request->paid_amount - $grandTotal,
                    'pay_method'         => $request->paid_method,
                    'user_id'            => auth()->id() ?? 1,
                    'transaction_amount' => $grandTotal,
                    'updated_by'         => auth()->id() ?? 1,
                ]
            );

            DB::commit();

            // return redirect()
            //     ->route('cashiers.index')
            //     ->with('success', "Order #{$order->id} updated successfully.");
            return redirect()->route('cashiers.edit', $order->id)->with('success', 'Data updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }



    public function destroy(Order $order)
    {
        DB::beginTransaction();

        try {
            // Eager load orderDetails so we can access them safely
            $order->load('orderDetails');

            // 1. RESTORE STOCK: Loop through items and return them to inventory
            foreach ($order->orderDetails as $detail) {
                $product = Product::find($detail->product_id);
                if ($product) {
                    $product->increment('quantity', $detail->quantity);
                }
            }

            // 2. DELETE DEPENDENT RECORDS
            // Because of constraints, we delete children before the parent
            $order->payment()->delete();
            $order->orderDetails()->delete();

            // 3. DELETE THE MAIN ORDER
            $order->delete();

            DB::commit();

            return redirect()
                ->route('cashiers.index')
                ->with('success', "Order #{$order->id} and its associated records have been successfully deleted.");
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->route('cashiers.index')
                ->with('error', 'Failed to delete order: ' . $e->getMessage());
        }
    }


    public function receipt(){

        return view('cashiers.receipt');
    }
}
