<?php
class PriceCalculator
{
    
    public function calculateTotal(Order $order): float
    {
        $precio_maximo = 100;
        $descuento_adicional = 5;
        $resultado = 0;
        

        foreach ($order->getItems() as $item) {
            $resultado += $item['price'] * $item['quantity'];
        }
        

        $discount = $order->getDiscountPercent();
        $total = $resultado;
        if ($discount > 0) {
            $total = $total - ($total * ($discount / 100));
        }

        //metodo para aplicar 5% descuento adicional si no es invitiado y su pera los 100€
        if(!$order->isGuest() && $resultado > $precio_maximo){
            $total = $total - ($total*($descuento_adicional/100));
        }
        

        return round($total, 2);
    }
}