Proyecto Ejemplos SOLID en PHP

Este proyecto contiene ejemplos prácticos y funcionales de cada principio SOLID aplicados en PHP.
Está diseñado para ejecutarse en un servidor local XAMPP y para probarse fácilmente con Postman simulando endpoints API.

---

Estructura de carpetas y archivos

localhost/EjemplosSOLID/
    /S_SRP/
        Pedido.php
        PedidoRepository.php
        NotificadorEmail.php
        index.php
    /O_OCP/
        Pedido.php
        DescuentoInterface.php
        DescuentoPorcentaje.php
        DescuentoFijo.php
        CalculadoraDescuento.php
        index.php
    /L_LSP/
        Pago.php
        PagoConTarjeta.php
        PagoConPayPal.php
        ProcesadorPago.php
        index.php
    /I_ISP/
        InterfacePedido.php
        InterfaceEnvio.php
        PedidoOnline.php
        PedidoLocal.php
        index.php
    /D_DIP/
        InterfaceRepositorio.php
        Pedido.php
        PedidoRepositorioMemoria.php
        PedidoRepositorioArchivo.php
        PedidoServicio.php
        index.php

---

Cada ejemplo usa un parámetro GET action para definir la acción a realizar por medio de la URI y se hacen peticiones en POST con JSON en el cuerpo (body) para simular llamadas API.

Ejemplo para S: Principio de Responsabilidad Única (Single Responsibility Principle)

- URL:
  POST http://localhost/EjemplosSOLID/S_SRP/index.php?action=crear_pedido

- Body JSON:

{
  "id": 101,
  "productos": [
    {"nombre": "Cafe", "precio": 85},
    {"nombre": "Leche", "precio": 15}
  ]
}

---

Ejemplo para O: Principio Abierto/Cerrado (Open/Closed Principle)

- URL:
  POST http://localhost/EjemplosSOLID/O_OCP/index.php?action=descuento

- Body JSON:

{
  "monto": 120,
  "tipo": "porcentaje",
  "valor": 30
}

(Opciones para tipo: "porcentaje" o "fijo")

---

Ejemplo para L: Principio de Sustitución de Liskov (Liskov Substitution Principle)

- URL:
  POST http://localhost/EjemplosSOLID/L_LSP/index.php?action=pagar

- Body JSON (para pago con tarjeta):

{
  "monto": 6500,
  "metodo": "tarjeta",
  "numeroTarjeta": "1234-5678-9012-3456"
}

- Body JSON (para pago con PayPal):

{
  "monto": 6500,
  "metodo": "paypal",
  "email": "arnold@correo.com"
}

---

Ejemplo para I: Principio de Segregación de Interfaces (Interface Segregation Principle)

- URL para pedido online:
  POST http://localhost/EjemplosSOLID/I_ISP/index.php?action=pedido_online

- Body JSON:

{
  "monto": 550,
  "direccion": "Escuintla, zona 3, Escuintla."
}

- URL para pedido local:
  POST http://localhost/EjemplosSOLID/I_ISP/index.php?action=pedido_local

- Body JSON:

{
  "monto": 250
}

---

Ejemplo para D: Principio de Inversión de Dependencias (Dependency Inversion Principle)

- URL:
  POST http://localhost/EjemplosSOLID/D_DIP/index.php?action=guardar_pedido

- Body JSON (guardar en memoria):

{
  "id": 202,
  "productos": ["Libro", "Lápiz", "Cuaderno"],
  "tipo_repositorio": "memoria"
}

- Body JSON (guardar en archivo):

{
  "id": 202,
  "productos": ["Libro", "Lápiz", "Cuaderno"],
  "tipo_repositorio": "archivo"
}

Desarrollado por: Arnold Avila
Fecha: Agosto 2025
