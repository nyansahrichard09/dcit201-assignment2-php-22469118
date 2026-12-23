# DCIT 201 Assignment 2 – PHP Object-Oriented Programming

## Student Information

- **Full Name:** Nyansah Richard
- **Student ID:** 22469118
- **Course:** DCIT 201 – Programming I
- **Assignment:** Assignment 2 – Object-Oriented Programming in PHP

## GitHub Repository

Repository: https://github.com/nyansahrichard09/dcit201-assignment2-php-22469118

## Project Structure

The assignment is divided into four folders, with each folder containing the implementation and test program for one OOP principle.

```text
dcit201-assignment2-php-22469118/
│
├── q1-encapsulation/
├── q2-inheritance/
├── q3-polymorphism/
├── q4-abstraction/
└── README.md
```

## Requirements

- PHP 8.4 or later
- Command-line terminal
- Visual Studio Code (recommended)

## How to Run the Programs

Open PowerShell in the main project folder and run each question separately.

### Question 1 – Encapsulation

```powershell
cd q1-encapsulation
php index.php
cd ..
```

### Question 2 – Inheritance

```powershell
cd q2-inheritance
php index.php
cd ..
```

### Question 3 – Polymorphism

```powershell
cd q3-polymorphism
php index.php
cd ..
```

### Question 4 – Abstraction

```powershell
cd q4-abstraction
php index.php
cd ..
```

---

# QUESTION 1: ENCAPSULATION

## Implementation

The `StudentRecord` class demonstrates encapsulation by protecting student information and controlling access to scores through public methods.

It uses:
- A public readonly student ID.
- A private student name.
- A private scores array.
- Validation methods to prevent invalid data.
- Methods for calculating averages and grades.

## Test Output

```text
===== STUDENT ACADEMIC RECORD =====

Student ID: 22469118
Student Name: Nyansah Richard

Adding Scores:
bool(true)
bool(true)
bool(true)

Testing Invalid Entries:
bool(false)
bool(false)
bool(false)

Academic Results:
Total Courses: 3
Average Score: 76.33
DCIT 201 Grade: A
DCIT 204 Grade: B+
MATH 121 Grade: C+
Unknown Course Grade: N/A

Testing Name Validation:
Error: Student name cannot be empty.

Testing Encapsulation:
Private scores cannot be accessed externally.
Student ID cannot be changed because it is readonly.

===== END OF TEST =====
```

## Explanation

### 1. What is the difference between private and readonly?

Private controls access to a property. It prevents direct access from outside the class.

Readonly prevents a property from being changed after it has been initialized.

### 2. Why is studentId public readonly while scores is private?

The student ID is public readonly because it should be accessible but must not be changed after creation.

The scores array is private because it should only be accessed and modified through the class methods, ensuring that validation rules are followed.

---

# QUESTION 2: INHERITANCE

## Implementation

The inheritance question demonstrates how child classes can reuse and extend the properties and methods of a parent class.

The classes include:

- `Product`
- `FoodItem`
- `ElectronicItem`
- `SmartPhone`

`FoodItem` and `ElectronicItem` inherit from `Product`, while `SmartPhone` inherits from `ElectronicItem`.

## Test Output

```text
===== CAMPUS SHOP PRODUCTS =====

Product Summaries:
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2026-12-20
Milk 1L (FD-002) - GHS 25.00 | Expiry Date: 2027-06-30
Laptop (EL-001) - GHS 4500.00 | Warranty: 24 months
Samsung Galaxy (SP-001) - GHS 3200.00 | Warranty: 12 months | Storage: 256GB

Expiry Checks:
Jasmine Rice expired: Yes
Milk expired: No

Applying 10% Discount to Smartphone:
Samsung Galaxy (SP-001) - GHS 2880.00 | Warranty: 12 months | Storage: 256GB

Inheritance Checks:
Is SmartPhone a Product? Yes
SmartPhone parent class: ElectronicItem
ElectronicItem parent class: Product

===== END OF TEST =====
```

## Explanation

### 1. Why can SmartPhone access name but not sku?

SmartPhone can access `name` because it is protected in the Product class. Protected properties are accessible within the parent class and its child classes.

It cannot directly access `sku` because sku is private. Private properties can only be accessed directly within the class where they are declared.

### 2. What happens when you try to override getSku() in FoodItem?

The `getSku()` method is declared final in the Product class. PHP does not allow child classes to override final methods.

Attempting to override it produces a fatal error similar to:

```text
Cannot override final method Product::getSku()
```

---

# QUESTION 3: POLYMORPHISM

## Implementation

The polymorphism question demonstrates how different payment classes can implement the same interface while providing different behaviours.

The payment methods are:

- `MobileMoney`
- `CardPayment`
- `CashPayment`
- `BankTransfer`

They all implement the `PaymentMethod` interface.

The checkout function accepts any payment method that implements this interface.

## Test Output

```text
===== CAMPUS SHOP PAYMENT SYSTEM =====

Payment Results:
Amount: GHS 200.00 | Method: Mobile Money (MTN) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 5678 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total Transaction Fees: GHS 10.50

Testing Invalid Mobile Money Number:
Error: Phone number must be 10 digits and start with 0.

===== END OF TEST =====
```

## Explanation

### 1. How does polymorphism work in the checkout function?

Polymorphism allows different payment objects to be treated through the same interface.

The checkout function accepts a `PaymentMethod` object and calls its methods. Each payment class provides its own implementation of the payment name and fee calculation.

### 2. How would you add a GiftVoucher payment method?

I would create a `GiftVoucher` class that implements the `PaymentMethod` interface.

The class would implement `getName()` and `getFee()`.

The new payment method could then be passed to the existing checkout function without changing its implementation.

---

# QUESTION 4: ABSTRACTION

## Implementation

The abstraction question demonstrates how interfaces, abstract classes and traits can be used to organize reusable code.

The main components are:

- `Exportable` interface
- `Timestampable` trait
- `ReportExporter` abstract class
- `CsvExporter` class
- `MarkdownExporter` class

The exporters generate reports in CSV and Markdown formats.

## Test Output

```text
===== STUDENT REPORT EXPORT SYSTEM =====

CSV REPORT:
Student Scores Report
Student,Course,Score
Richard Nyansah,DCIT 201,85
Comfort Sarpong,DCIT 204,76
Victor Amoah,MATH 121,68
Total Records: 3
Generated on 2026-12-23

MARKDOWN REPORT:
Student Scores Report
| Student | Course | Score |
| --- | --- | --- |
| Richard Nyansah | DCIT 201 | 85 |
| Comfort Sarpong | DCIT 204 | 76 |
| Victor Amoah | MATH 121 | 68 |

Total Records: 3
Generated on 2026-12-23

Saving Reports:
CSV saved to: output/student_scores.csv
Markdown saved to: output/student_scores.md

Testing Abstract Class:
Error: Cannot instantiate an abstract class.

===== END OF TEST =====
```

## Explanation

### 1. Why is export() final while formatHeader() and formatRow() are abstract?

The export() method is final to ensure that child classes follow the same report-generation process.

The formatHeader() and formatRow() methods are abstract because different exporters need different formatting implementations.

### 2. What is the difference between an interface, abstract class and trait?

- **Interface:** Defines methods that implementing classes must provide.
- **Abstract class:** Provides shared properties and methods while allowing child classes to implement abstract methods.
- **Trait:** Allows reusable methods to be shared among different classes without inheritance.

---

# AI TOOL DECLARATION

I used ChatGPT as an AI learning and assistance tool during this assignment.

It helped me understand object-oriented programming concepts, interpret error messages, review code and troubleshoot problems.

I reviewed and tested the implementations and used the explanations to improve my understanding of the PHP concepts demonstrated in this assignment.