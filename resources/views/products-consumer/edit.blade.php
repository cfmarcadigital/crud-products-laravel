 @extends('layouts.app')

 @section('content')
     <div class="container">
         <h2>Product Edit</h2>
         <p>{{ $product->name }}</p>
         <form action="{{ route('products-consumer.update', $product) }}" method="POST">
             @csrf
             @method('PUT')
             <div class="form-group">
                 <label for="name">Name</label>
                 <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
             </div>
             <div class="form-group">
                 <label for="description">Description</label>
                 <input type="text" name="description" class="form-control" value="{{ $product->description }}">
             </div>
             <div class="form-group">
                 <label for="price">Price</label>
                 <input type="number" name="price" step="0.01" class="form-control" value="{{ $product->price }}"
                     required>
             </div>
             <div class="form-group">
                 <label for="stock">Stock</label>
                 <input type="number" name="stock" class="form-control" value="{{ $product->stock }}" required>
             </div>
             <div class="form-group">
                 <label for="available">
                     <input type="checkbox" name="available" value="{{ $product->available }}">
                     Available</label>
             </div>
             <div>
                 <button type="submit" class="btn btn-primary">Update</button>
                 <a href="{{ route('products-consumer.index') }}" class="btn btn-secondary">Back</a>
             </div>
         </form>
     </div>
 @endsection
