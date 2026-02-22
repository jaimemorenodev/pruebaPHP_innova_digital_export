# prueba-php

## Bug encontrado
El error fue localizado en el cálculo del total del pedido. La cantidad de los productos siempre se trataba como 1, independientemente de la cantidad real seleccionada.

## Bug corregido
El problema se solucionó utilizando la propiedad "quantity" de cada producto en lugar de un valor fijo, permitiendo así calcular correctamente el precio total según la cantidad de productos.

## Nueva funcionalidad: descuento adicional
Se añadió una nueva regla de descuento que aplica un 5% adicional sobre el total del pedido cuando se cumplen las siguientes condiciones:
- El usuario no es invitado.
- El total del pedido es superior a 100.

## Creación de ramas y merges finales
- Se creó la rama "corregir-bug" para solucionar el problema del cálculo de cantidades.
- Se creó la rama "nueva-regla-descuento" para implementar la nueva regla de descuento.
- Ambas ramas fueron fusionadas posteriormente en la rama principal "main".