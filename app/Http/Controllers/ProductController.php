<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function Product_list()
    {
        $products = Product::all();

        return view('product.product-list', compact('products'));
    }

    public function Product_add(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $this->validated($request);

            DB::transaction(function () use ($data) {
                $product = Product::create($data);

                // product_id is the same as Id
                $product->product_id = $product->Id;
                $product->save();
            });

            return redirect('/admin/products/products-list')->with('success', 'Product added.');
        }

        return view('product.product-add', ['product' => new Product]);
    }

    public function Product_edit(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        if ($request->isMethod('post')) {
            $product->update($this->validated($request, $product->Id));

            return redirect('/admin/products/products-list')->with('success', 'Product updated.');
        }

        return view('product.product-edit', compact('product'));
    }

    public function Product_delete($id)
    {
        Product::findOrFail($id)->delete();

        return redirect('/admin/products/products-list')->with('success', 'Product deleted.');
    }

    // Shared by add and edit
    private function validated(Request $request, $id = null): array
    {
        $data = $request->validate([
            // SKU must be unique; on edit, ignore the product being edited
            'product_model'        => [
                'required', 'string', 'max:255',
                Rule::unique('products', 'product_model')->ignore($id, 'Id'),
            ],
            'product_price'        => 'required|numeric|min:0|max:99999999.99',
            'product_actual_price' => 'required|numeric|min:0|max:99999999.99',
            'product_description'  => 'required|string|max:255',
            'product_description2' => 'required|string|max:255',
            'product_feature'      => 'required|string',
            'status'               => 'required|in:active,deactive',
        ], [
            'product_model.unique' => 'A product with this SKU already exists.',
        ]);

        // One line in the textarea = one feature
        $data['product_feature'] = array_values(array_filter(
            array_map('trim', explode("\n", $data['product_feature']))
        ));
        $data['updated_by'] = auth()->id() ?? 0;

        return $data;
    }
}