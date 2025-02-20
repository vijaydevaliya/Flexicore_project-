<?php
    namespace App\Http\Controllers\Admin;

    use App\Http\Controllers\Controller;
    use Illuminate\Http\Request;
    use App\Models\Product;
    use App\Models\ProductRecommendation;

    class ProductRecommendationController extends Controller
    {
        public function index()
        {
            // Retrieve all recommendations with their associated product and recommended product
            $recommendations = ProductRecommendation::with('product', 'recommendedProduct')->get();
            return view('admin.recommendations.index', compact('recommendations'));
        }

        // Show create recommendation form
        public function create()
        {
            // Fetch all products for selection
            $products = Product::all();
            return view('admin.recommendations.create', compact('products'));
        }

        // Store a new recommendation
        public function store(Request $request)
        {
            // Validate the request to ensure valid product IDs and type
            $request->validate([
                'product_id' => 'required|exists:products,id',
                'recommended_product_id' => 'required|exists:products,id|different:product_id',  // Ensure recommended product is not the same as the product

            ]);

            // Create a new recommendation with the provided product and recommended product
            ProductRecommendation::create([
                'product_id' => $request->product_id,
                'recommended_product_id' => $request->recommended_product_id,

            ]);

            // Redirect back with success message
            return redirect('admin/recommendations')->with('success', 'Recommendation added successfully.');
        }

        // Show edit recommendation form
        public function edit($id)
        {
            // Fetch the product recommendations for the given recommendation ID
            $products = Product::all();
            $recommendation = ProductRecommendation::find($id);  // Find the specific recommendation
            return view('admin.recommendations.edit', compact('products', 'recommendation'));
        }

        // Update a recommendation
        public function update(Request $request, $id)
        {
            // Validate the incoming request data
            $request->validate([
                'recommended_product_id' => 'required|exists:products,id|different:product_id',  // Ensure the recommended product exists and is not the same as the main product

            ]);

            // Fetch the recommendation entry by its ID
            $productRecommendation = ProductRecommendation::find($id);

            // Check if the recommendation exists
            if (!$productRecommendation) {
                return redirect()->back()->withErrors(['error' => 'Product Recommendation not found']);
            }

            // Update the recommendation with the new recommended product and type
            $productRecommendation->recommended_product_id = $request->recommended_product_id;

            $productRecommendation->save();

            // Redirect back with success message
            return redirect('admin/recommendations')->with('success', 'Recommendation updated successfully.');
        }

        // Delete a recommendation
        public function destroy($id)
        {
            // Delete the recommendation by its ID
            $recommendation = ProductRecommendation::find($id);
            if ($recommendation) {
                $recommendation->delete();
                return redirect('admin/recommendations')->with('success', 'Recommendation deleted successfully.');
            } else {
                return redirect('admin/recommendations')->withErrors(['error' => 'Recommendation not found']);
            }
        }
    }
