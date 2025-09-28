<style>
    .product-card-<?PHP echo $product["id"]?> {
        background-color: hsl(<?PHP echo (10 * $product["id"])?> 80% 50%);
    }
</style>

<div class="product-card product-card-<?=$product["id"]?>">
    <h3><?php echo $product['name']?></h3>
    <p><?PHP echo number_format($product['price'], 2 , '.', ',') ?></p>
</div>