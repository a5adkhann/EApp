@include("frontend.base.header")


<table class="container table" style="margin-top: 100px;">
    <tr>
        <th>Index</th>
        <th>Product Name</th>
        <th>Product Price</th>
        <th>Action</th>
    </tr>
    
    @foreach ($cart as $item)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $item['product_name'] }}</td>
        <td>{{ $item['product_price'] }}</td>
        <td><a href="/deletecartitem/{{ $item['id'] }}">Remove</a></td>
    </tr>

    @endforeach
    
</table>
</section>



@include("frontend.base.footer")