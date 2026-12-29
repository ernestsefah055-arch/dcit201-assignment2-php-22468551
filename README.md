# dcit201-assignment2-php-22468551
- Name:Ernest Sefah Agyapong
- StudentId: 22468551
- Link to my repository:https://github.com/ernestsefah055-arch/dcit201-assignment2-php-22468551.git

## How to Run Each Question

Run from the repository root (or from inside PhpStorm's Terminal):

`bash
- php q1-encapsulation/index.php
- php q2-inheritance/index.php
- php q3-polymorphism/index.php
- php q4-abstraction/index.php

# README NOTES FOR Q1
- Difference between private and readonly: private restricts visibility so only code inside StudentRecord can read or write the property. readonly restricts reassignment after initialization-it can be set once (for example, in the constructor) and cannot be overwritten afterward.
- Why $studentId is public readonly while $scores is private: External callers need to read a student's ID without mutating it, whereas $scores stays private so scores can only enter through addScore() (enforcing course-code formatting, 0–100 bounds, and duplicate checks)

## **OUTPUT FOR q1-encapsulation**

Student: Ernest Sefah Agyapong (22468551)
bool(true)
bool(true)
bool(false)
bool(false)
bool(false)
Course count: 2
Average: 78.75
DCIT 201 grade: A
DCIT 203 grade: B
STAT 211 grade: N/A
Empty name rejected: Student name cannot be empty.
Private $scores blocked: Cannot access private property StudentRecord::$scores
Readonly $studentId blocked: Cannot modify readonly property StudentRecord::$studentId

# README NOTE FOR Q2
- Why SmartPhone can use $this->name but not $this->sku: $name is protected, so subclasses in the inheritance chain (ElectronicItem and SmartPhone) inherit access to it. $sku is private to Product, so subclasses cannot access $this->sku directly and must use getSku()
- Overriding getSku() in FoodItem: Attempting to override final public function getSku() triggers:
Fatal error: Cannot override final method Product::getSku()
This is because getSku() is marked final, PHP prevents subclasses from replacing or altering its behavior.

# OUTPUT FOR q2-inheritance
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-07-15
Fresh Milk 1L (FD-002) - GHS 28.00 | Expires: 2026-10-01
Charger (EL-010) - GHS 350.00 | Warranty: 12 months
Iphone 11 (SP-100) - GHS 4800.00 | Warranty: 24 months | Storage: 256GB
Fresh expired? no
Milk expired? yes
Phone after 10% discount: Iphone 11 (SP-100) - GHS 4320.00 | Warranty: 24 months | Storage: 256GB
bool(true)
Direct parent of SmartPhone: ElectronicItem


# README NOTES FOR q3-polymorphism
- How checkout() produces different results without changing: checkout(PaymentMethod $method, float $amount) depends on the PaymentMethod interface. At runtime, PHP uses dynamic dispatch to invoke whichever concrete getName() and getFee() implementation the passed object provides.

- Supporting a gift voucher payment: Add a new GiftVoucherPayment implements PaymentMethod class implementing getName() and getFee(). You do not need to modify checkout() or any existing payment classes.

**OUTPUT FOR q3** 
- Amount: GHS 200.00 | Method: Mobile Money (MTN - 0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
  Amount: GHS 200.00 | Method: Card ending in 4444 | Fee: GHS 5.00 | Total: GHS 205.00
  Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
  Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
  Total fees: GHS 10.50
  Invalid phone rejected: Phone must be 10 digits starting with 0.




# README NOTES FOR q4-abstraction
- final export() vs abstract methods: export() is final so every exporter follows the same header → rows → footer order; formatHeader() and formatRow() are abstract so each exporter writes its own format.

- ***Interface vs abstract class vs trait:***
Interface (Exportable): The required methods/contract.

Abstract class (ReportExporter): Shared data ($title, $date), default footer, and the final export flow.

Trait (Timestampable): Reusable stamp() helper mixed into the class.


## OUTPUT FOR q4
student,score
Pearl,91
Ernest,78
Esi,84
Records: 3 | Generated on 2026-12-28

# Lab 1 Scores

| student | score |
| --- | --- |
| Pearl | 91 |
| Ernest | 78 |
| Esi | 84 |

Records: 3 | Generated on 2026-12-28

Saved CSV: C:\Users\User\Downloads\dcit201-assignment2-php-22468551\q4-abstraction/output/scores.csv
Saved MD:  C:\Users\User\Downloads\dcit201-assignment2-php-22468551\q4-abstraction/output/scores.md
Cannot instantiate ReportExporter: Cannot instantiate abstract class ReportExporter



***AI USAGE***
I used AI to help me brainstorm my method implementations, however I wrote the code myself.I also used it to draft some of my readme notes. 



