 @extends('layouts.app')

 @section('content')
     <div class="container">
         <h2>Product Create</h2>
         <form action="{{ route('products.store') }}" method="POST" class="form">
             @csrf
             <div class="form-group">
                 <label for="name">Name</label>
                 <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                 @error('name')
                     <div class="invalid-feedback">
                         {{ $message }}
                     </div>
                 @enderror
             </div>
             <div class="form-group">
                 <label for="description">Description</label>
                 <input type="text" name="description" class="form-control @error('description') is-invalid @enderror" value="{{ old('description') }}">
                 @error('description')
                     <div class="invalid-feedback">
                         {{ $message }}
                     </div>
                 @enderror
             </div>
             <div class="form-group">
                 <label for="price">Price</label>
                 <input type="number" name="price" step="0.01" class="form-control @error('price') is-invalid @enderror" value="{{ old('price') }}" required>
                 @error('price')
                     <div class="invalid-feedback">
                         {{ $message }}
                     </div>
                 @enderror
             </div>
             <div class="form-group">
                 <label for="stock">Stock</label>
                 <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock') }}" required>
                 @error('stock')
                     <div class="invalid-feedback">
                         {{ $message }}
                     </div>
                 @enderror
             </div>
             <div class="form-group">
                 <label for="available">
                     <input type="checkbox" name="available" value="1">
                     Available</label>
             </div>
             <div>
                 <button type="submit" class="btn btn-success">Save</button>
                 <a href="{{ route('products.index') }}" class="btn btn-secondary">Back</a>
             </div>
         </form>
     </div>
 @endsection
