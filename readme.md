# 💳 PHP Payment Integration (SOLID + Factory Method)

This project demonstrates how to design a **payment integration system** in **pure PHP** using **SOLID principles** and the **Factory Method pattern**, without any framework like Laravel.

---

## 🧱 Folder Structure

```
/payment-system
│
├── index.php
├── PaymentGatewayInterface.php
├── StripePayment.php
├── PayPalPayment.php
├── FatoorahPayment.php
├── PaymentFactory.php
└── PaymentService.php
```

---

## 🧩 Step-by-Step Implementation

### 1️⃣ `PaymentGatewayInterface.php`

```php
<?php

interface PaymentGatewayInterface
{
    public function pay(float $amount): string;
}
```

**🧠 English:**
We start by defining a common **interface** that all payment gateways will follow.
Every gateway (Stripe, PayPal, Fatoorah, etc.) must implement the `pay()` method.

**🇸🇦 بالعربية:**
بدأنا بإنشاء واجهة (Interface) لتحديد العقد الذي يجب أن تلتزم به جميع بوابات الدفع.
الهدف أن كل Gateway يكون عندها نفس الدالة `pay()`.
هذا يطبق مبدأ **Liskov Substitution (L)** — أي يمكن استبدال أي كائن بآخر طالما يطبّق نفس الواجهة.

---

### 2️⃣ `StripePayment.php`

```php
<?php

require_once 'PaymentGatewayInterface.php';

class StripePayment implements PaymentGatewayInterface
{
    public function pay(float $amount): string
    {
        // Imagine calling Stripe API here
        return "✅ Paid $$amount via Stripe.";
    }
}
```

**🧠 English:**
A concrete class for Stripe that implements the interface and handles its own payment logic.

**🇸🇦 بالعربية:**
أنشأنا كلاس يمثل بوابة الدفع Stripe ويطبّق الواجهة.
كل كلاس مسؤولة فقط عن منطقها الخاص.
هذا يحقق مبدأ **Single Responsibility (S)** — المسؤولية الواحدة.

---

### 3️⃣ `PayPalPayment.php`

```php
<?php

require_once 'PaymentGatewayInterface.php';

class PayPalPayment implements PaymentGatewayInterface
{
    public function pay(float $amount): string
    {
        return "✅ Paid $$amount via PayPal.";
    }
}
```

**🇸🇦 بالعربية:**
بنفس الفكرة، أنشأنا كلاس لـ PayPal تطبّق نفس الواجهة.
بالتالي يمكننا إضافة بوابات جديدة دون تعديل الكود الحالي.
هذا يطبق مبدأ **Open/Closed (O)** — "مفتوح للإضافة، مغلق للتعديل".

---

### 4️⃣ `FatoorahPayment.php`

```php
<?php

require_once 'PaymentGatewayInterface.php';

class FatoorahPayment implements PaymentGatewayInterface
{
    public function pay(float $amount): string
    {
        return "✅ Paid $$amount via Fatoorah.";
    }
}
```

**🇸🇦 بالعربية:**
أنشأنا كلاس جديدة لبوابة Fatoorah بنفس القواعد السابقة.
المرونة العالية هنا نتيجة تطبيق SOLID بشكل سليم.

---

### 5️⃣ `PaymentFactory.php`

```php
<?php

require_once 'StripePayment.php';
require_once 'PayPalPayment.php';
require_once 'FatoorahPayment.php';

class PaymentFactory
{
    public static function create(string $gateway): PaymentGatewayInterface
    {
        switch (strtolower($gateway)) {
            case 'stripe':
                return new StripePayment();
            case 'paypal':
                return new PayPalPayment();
            case 'fatoorah':
                return new FatoorahPayment();
            default:
                throw new Exception("❌ Unsupported payment gateway: $gateway");
        }
    }
}
```

**🧠 English:**
The **Factory Method** pattern decides which payment class to instantiate.
The rest of the system doesn't need to know how objects are created.

**🇸🇦 بالعربية:**
طبقنا هنا **نمط Factory Method** عشان نفصل عملية الإنشاء عن المنطق الرئيسي.
يعني لو ضفنا Gateway جديدة، نضيفها فقط هنا.
هذا يحقق مبدأ **Dependency Inversion (D)** — نعتمد على تجريد وليس على كلاس محددة.

---

### 6️⃣ `PaymentService.php`

```php
<?php

require_once 'PaymentFactory.php';

class PaymentService
{
    public function processPayment(string $gateway, float $amount): string
    {
        $payment = PaymentFactory::create($gateway);
        return $payment->pay($amount);
    }
}
```

**🧠 English:**
Handles the main payment process using the factory.
It doesn't need to know which gateway is being used.

**🇸🇦 بالعربية:**
كلاس الخدمة (Service) تنفذ عملية الدفع العامة دون أي اهتمام بتفاصيل كل Gateway.
هذا يعزز **Single Responsibility (S)** و **Dependency Inversion (D)**.

---

### 7️⃣ `index.php`

```php
<?php

require_once 'PaymentService.php';

$service = new PaymentService();

try {
    echo $service->processPayment('stripe', 150.75) . "<br>";
    echo $service->processPayment('paypal', 89.99) . "<br>";
    echo $service->processPayment('fatoorah', 300.00) . "<br>";

    // Try unsupported gateway
    // echo $service->processPayment('cash', 100.00);
} catch (Exception $e) {
    echo $e->getMessage();
}
```

**🧠 English:**
The main entry point.
We just call the service and it handles everything else under the hood.

**🇸🇦 بالعربية:**
في `index.php` بنشغل النظام بكل بساطة، بدون أي تفاصيل داخلية.
كده طبقنا فعليًا كل مبادئ **SOLID** وكل كود مسؤول عن دوره فقط.

---

## ⚙️ Output Example

When you run:

```bash
php -S localhost:8000
```

Then open `http://localhost:8000`, you'll see:

```
✅ Paid $150.75 via Stripe.
✅ Paid $89.99 via PayPal.
✅ Paid $300 via Fatoorah.
```

---

## 🧠 SOLID Summary

| Principle                     | Applied Where                      | Meaning                                     |
| ----------------------------- | ---------------------------------- | ------------------------------------------- |
| **S** (Single Responsibility) | Each Gateway class + Service class | Each class does one job only                |
| **O** (Open/Closed)           | Adding new gateways                | Extend without modifying existing code      |
| **L** (Liskov Substitution)   | Interface                          | Any gateway can replace another             |
| **I** (Interface Segregation) | `PaymentGatewayInterface`          | Focused, simple interface                   |
| **D** (Dependency Inversion)  | Factory & Service                  | Depend on abstraction, not concrete classes |

---

## 🏗️ Future Improvements

* Add more gateways (e.g. ApplePay, GooglePay)
* Load configuration from `.env` or JSON
* Use dependency injection container
* Add unit tests for each gateway

---

## 💡 Summary (Quick Arabic Recap)

> بدأنا نفكر من الأعلى (index.php):
> نريد تنفيذ دفع بدون معرفة التفاصيل → نحتاج **Service**
> الـ Service يحتاج طريقة لإنشاء البوابات → استخدمنا **Factory Method**
> كل بوابة لازم تتبع عقد واحد → أنشأنا **Interface**
> كل كلاس تنفذ وظيفتها فقط → طبقنا **Single Responsibility**
> لو أضفنا Gateway جديدة → نضيف كلاس فقط → طبقنا **Open/Closed**
> في النهاية، الكود أصبح منظم، قابل للتوسع، وسهل الفهم 💪

---

### 🧑‍💻 Author

**Mohamed Hassan**
*Example project to demonstrate clean PHP architecture with SOLID principles.*
