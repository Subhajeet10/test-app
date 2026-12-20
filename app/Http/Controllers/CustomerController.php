<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function Customer_list()
    {
        $customers = Customer::all();

        return view('customer.customer-list', compact('customers'));
    }

    public function Customer_add(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $this->validated($request);
            $data['status'] = 'deactive';
            DB::transaction(function () use ($data) {
                $customer = Customer::create($data);

                // customer_id is the same as Id
                
               
                $customer->customer_id = $customer->id;
                $customer->save();
            });

            return redirect('/customers/customers-list')->with('success', 'Customer added.');
        }

        return view('customer.customer-add', ['customer' => new Customer]);
    }

    public function Customer_edit(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        if ($request->isMethod('post')) {
            $customer->update($this->validated($request, $customer->id));

            return redirect('/customers/customers-list')->with('success', 'Customer updated.');
        }

        return view('customer.customer-edit', compact('customer'));
    }

    public function customer_delete($id)
    {
        Customer::findOrFail($id)->delete();

        return redirect('/customers/customers-list')->with('success', 'Customer deleted.');
    }

    // Shared by add and edit
    private function validated(Request $request, $id = null): array
    {
        $data = $request->validate([
            // SKU must be unique; on edit, ignore the product being edited
        'name'    => 'string|max:255',
    'email'   => ['required', 'email', Rule::unique('customer', 'email')->ignore($id, 'id')],
     Rule::unique('products', 'product_model')->ignore($id, 'Id'),
    'phone'   => 'required|digits:10',
    'status'  => 'sometimes|required|in:active,deactive',
    'address' => 'required|string|max:255',
            ],[
            'email.unique' => 'A customer with this email already exists.',
        ]);

     
    
        $data['updated_by'] = auth()->id() ?? 0;

        return $data;
    }
}