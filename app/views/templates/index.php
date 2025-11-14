<h1>Page Index</h1>

<h2>ID product</h2>
<? var_dump($product->id); ?>


<h2>Names products</h2>
<? foreach($products as $item): ?>
	<p>
		<? echo $item['name']; ?>
	</p>
<? endforeach; ?>