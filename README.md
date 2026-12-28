# DCIT 201 – Assignment 2

## Object-Oriented Programming Principles in PHP

### Student Information

- **Name:** Kpodo Harrison Agbenyega
- **Student ID:** 22460524
- **Course:** DCIT 201 – Programming I
- **Academic Year:** 2026/2027
- **Semester:** First Semester

### GitHub Repository

[DCIT 201 Assignment 2 – PHP](https://github.com/kpodoharrison2-png/dcit201-assignment2-php-22460524)

---

# Question 1: Encapsulation

### Description

This question demonstrates encapsulation using a `StudentRecord` class. It protects student information and scores using private and readonly properties.

### Main Features

- Uses constructor property promotion.
- Uses a public readonly student ID.
- Keeps the student's name and scores private.
- Validates student names, course codes and scores.
- Prevents duplicate course entries.
- Calculates the average score and assigns grades.
- Uses a match expression to determine grades.

### Sample Output

```text
STUDENT ACADEMIC RECORD
-----------------------
Student ID: 22460524
Student Name: Kpodo Harrison

ADDING SCORES
DCIT 201: Added
STAT 111: Added
MATH 121: Added

TESTING INVALID SCORES
Score above 100: Rejected
Duplicate course: Rejected
Bad course code: Rejected

COURSE COUNT: 3
AVERAGE SCORE: 76.00

STUDENT GRADES
DCIT 201: A
STAT 111: B+
MATH 121: C+
DCIT 203: N/A

TESTING EMPTY NAME
Rejected: Name cannot be empty.

TESTING PRIVATE PROPERTY
Access denied: Cannot access private property StudentRecord::$scores

TESTING READONLY STUDENT ID
Modification denied: Cannot modify readonly property StudentRecord::$studentId
```

### Theory

**1. What is the difference between private and readonly properties?**

A private property can only be accessed inside the class where it is declared. A readonly property can be initialized once and cannot be changed afterwards.

**2. Why is the student ID public readonly while the scores are private?**

The student ID is public readonly because it should be accessible but must not be changed after creation. Scores are private because they need to be protected from direct modification and must only be changed through validated methods.

---

# Question 2: Inheritance

### Description

This question demonstrates inheritance by creating different product classes that share common properties and methods from a parent `Product` class.

### Main Features

- `Product` is the parent class.
- `FoodItem` extends Product.
- `ElectronicItem` extends Product.
- `SmartPhone` extends ElectronicItem.
- Uses protected and private properties.
- Uses the parent constructor.
- Checks food expiry dates.
- Applies discounts to products.
- Uses final methods to prevent overriding.

### Sample Output

```text
CAMPUS SHOP PRODUCTS
--------------------
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2026-12-20
Milk Powder (FD-002) - GHS 85.00 | Expiry Date: 2027-06-15
Laptop (EL-001) - GHS 4,500.00 | Warranty: 24 months
Samsung Galaxy (SP-001) - GHS 3,000.00 | Warranty: 12 months | Storage: 256 GB

FOOD EXPIRY CHECK
Jasmine Rice expired: Yes
Milk Powder expired: No

SMARTPHONE DISCOUNT
Before discount: Samsung Galaxy (SP-001) - GHS 3,000.00 | Warranty: 12 months | Storage: 256 GB
After 10% discount: Samsung Galaxy (SP-001) - GHS 2,700.00 | Warranty: 12 months | Storage: 256 GB

INHERITANCE CHECK
Is SmartPhone a Product? Yes
SmartPhone parent class: ElectronicItem
```

### Theory

**1. Why can SmartPhone access `$this->name` but not `$this->sku`?**

The name property is protected, so it can be accessed by the parent class and its child classes. The SKU property is private, so it can only be accessed directly inside the Product class.

**2. What happens if FoodItem tries to override the final `getSku()` method?**

PHP produces a fatal error because a final method cannot be overridden by a child class.

Example error:

```text
Cannot override final method Product::getSku()
```

**3. Why is inheritance useful?**

Inheritance allows child classes to reuse properties and methods from a parent class. It reduces code repetition and makes programs easier to maintain.

---

# Question 3: Polymorphism

### Description

This question demonstrates polymorphism using an interface called `PaymentMethod`. Different payment classes implement the same interface but calculate their transaction fees differently.

### Main Features

- Uses a backed enum called `Network`.
- Uses a `PaymentMethod` interface.
- Implements Mobile Money, Card Payment, Cash Payment and Bank Transfer.
- Calculates fees according to each payment method.
- Uses one checkout function for all payment methods.
- Validates mobile money phone numbers.
- Uses an array of different payment objects.

### Sample Output

```text
PAYMENT CHECKOUT SYSTEM
-----------------------
MTN Mobile Money | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Card ending in 5678 | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Cash | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
GCB Bank Transfer | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50

TOTAL PAYMENT FEES: GHS 10.50

INVALID MOBILE MONEY TEST
Rejected: Phone number must contain 10 digits and start with 0.
```

### Theory

**1. How does polymorphism work in this program?**

Polymorphism allows different payment classes to use the same interface while providing their own implementations of its methods. For example, Mobile Money charges 1%, Card Payment charges 2.5%, Cash charges no fee, and Bank Transfer charges a fixed GHS 3.50.

The checkout function accepts any object that implements the `PaymentMethod` interface. It does not need to know the specific payment class.

**2. How can a new Gift Voucher payment method be added?**

A new `GiftVoucher` class can be created that implements the `PaymentMethod` interface. It must provide its own `getName()` and `getFee()` methods. It can then be added to the payments array without changing the checkout function.

---

# Question 4: Abstraction

### Description

This question demonstrates abstraction using an interface, an abstract class and a trait to create different report exporters.

### Main Features

- Uses an `Exportable` interface.
- Uses a `Timestampable` trait.
- Uses an abstract `ReportExporter` class.
- Implements `CsvExporter` and `MarkdownExporter`.
- Uses abstract methods for formatting.
- Uses a final export method.
- Saves generated reports into an output folder.
- Prevents direct instantiation of the abstract class.

### Sample Output

```text
CSV REPORT
----------
Student Performance Report
Student,Course,Score
"Ama","DCIT 201","85"
"Kojo","STAT 111","78"
"Abena","MATH 121","92"
Records: 3
Generated on 2026-12-28

MARKDOWN REPORT
---------------
# Student Performance Report

| Student | Course | Score |
| --- | --- | --- |
| Ama | DCIT 201 | 85 |
| Kojo | STAT 111 | 78 |
| Abena | MATH 121 | 92 |

**Records:** 3

Generated on 2026-12-28

SAVING REPORTS
--------------
CSV saved to: output/student-report.csv
Markdown saved to: output/student-report.md

ABSTRACT CLASS TEST
Rejected: Cannot instantiate an abstract class.
```

### Theory

**1. What is the difference between an abstract method and a final method?**

An abstract method has no implementation in the abstract class and must be implemented by its concrete child classes. A final method has an implementation but cannot be overridden by child classes.

**2. What is the difference between an interface, an abstract class and a trait?**

- An interface defines methods that implementing classes must provide.
- An abstract class can contain both implemented and abstract methods, as well as properties.
- A trait allows methods to be reused in different classes without using inheritance.

**3. Why is abstraction important?**

Abstraction hides unnecessary implementation details and exposes only the important operations. It makes programs easier to organize, extend and maintain.

---

# How to Run the Programs

### Requirements

- PHP 8.1 or higher.
- Visual Studio Code or another code editor.
- Git.

### Running Question 1

```bash
cd q1-encapsulation
php index.php
```

### Running Question 2

```bash
cd q2-inheritance
php index.php
```

### Running Question 3

```bash
cd q3-polymorphism
php index.php
```

### Running Question 4

```bash
cd q4-abstraction
php index.php
```

Each question has its own `index.php` file for testing.

---

# Project Structure

```text
dcit201-assignment2-php/
│
├── q1-encapsulation/
│   ├── StudentRecord.php
│   └── index.php
│
├── q2-inheritance/
│   ├── Product.php
│   ├── FoodItem.php
│   ├── ElectronicItem.php
│   ├── SmartPhone.php
│   └── index.php
│
├── q3-polymorphism/
│   ├── Network.php
│   ├── PaymentMethod.php
│   ├── MobileMoney.php
│   ├── CardPayment.php
│   ├── CashPayment.php
│   ├── BankTransfer.php
│   └── index.php
│
├── q4-abstraction/
│   ├── Exportable.php
│   ├── Timestampable.php
│   ├── ReportExporter.php
│   ├── CsvExporter.php
│   ├── MarkdownExporter.php
│   ├── saveReport.php
│   ├── index.php
│   └── output/
│       ├── student-report.csv
│       └── student-report.md
│
└── README.md
```

---

# AI Usage Declaration

ChatGPT was used as a learning and development support tool during this assignment. It provided explanations of object-oriented programming concepts, coding guidance, troubleshooting assistance and help reviewing the implementation.

I created, tested and ran the program files and reviewed the results as part of completing the assignment.
