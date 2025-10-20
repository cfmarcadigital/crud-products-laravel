 @extends('layouts.app')

 @section('content')
     <div class="container">
         <div>
             <h2>Product Detail</h2>
             <p><strong>Name:</strong> {{ $product->name }}</p>
             <p><strong>Description:</strong> {{ $product->description }}</p>
             <p><strong>Price:</strong> Bs. {{ $product->price }}</p>
             <p><strong>Stock:</strong> {{ $product->stock }} units</p>
             <p><strong>Available:</strong> {{ $product->available == 1 ? 'Yes' : 'No' }}</p>
         </div>
         <div>
             <a class="btn btn-secondary" href="{{ route('products-consumer.index') }}">Back</a>
         </div>
     </div>
 @endsection
