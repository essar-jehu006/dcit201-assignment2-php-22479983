DCIT 201 – ASSIGNMENT 2 (PHP OOP)

Name: Essar Jehu
ID: 22479983
Git Hub Repo: https://github.com/essar-jehu006/dcit201-assignment2-php-22479983

How To Run

In each folder open a terminal and run "php index.php". Note that PHP 8.1+ is required for "readonly" properties and backed options. I’ve tested this on PHP 8.3.6.

Q1: "cd q1-encapsulation && php index.php"

Q2: "cd q2-inheritance && php index.php"

Q3: "cd q3-polymorphism && php index.php"

Q4: "cd q4-abstraction && php index.php"

Q1: Encapsulation (Student Academic Record)

Output:
Student: Essar Jehu (22479983)
Valid DCIT 201: true
Valid MATH 223: true
Score > 100 rejected: false
Duplicate rejected: false
Bad code rejected: false
Courses: 2
DCIT 201 Score: 84.5
Average: 78.25
Grade DCIT 201: A
Grade MATH 223: B
Grade TESS 101: N/A
Empty name caught: Name cannot be empty.
Private $scores caught: Cannot access private property StudentRecord::$scores
Readonly $studentId caught: Cannot modify readonly property StudentRecord::$studentId

Questions

What is the difference between "private" and "readonly"?
"private" allows you to control who can access a variable (code outside the class can’t see or modify it). "readonly" allows you to decide whether a variable can be changed. Once the variable is set (in the constructor) it cannot be overwritten.

Why is "$studentId" "public readonly" and "$scores" "private"?
The "$studentId" can be read by other code but should not be modified once the record has been made hence "public readonly". The scores should not be seen by other code hence "private". This means that any score added has to go through the "addScore()" function which validates the course code, score (0-100) and whether there is a duplicate course.

Q2: Inheritance (Campus Shop Products)

Output:
Fresh Milk (FD-001) - GHS 25.00 | Expires: 2025-01-10 | Expired today? yes
Jasmine Rice 5kg (FD-002) - GHS 120.00 | Expires: 2027-06-01 | Expired today? no
Campus TV 32" (EL-010) - GHS 1800.00 | Warranty: 12 months
Pixel 9a (PH-100) - GHS 4200.00 | Warranty: 24 months | Storage: 256GB
After 10% discount: Pixel 9a (PH-100) - GHS 3780.00 | Warranty: 24 months | Storage: 256GB
SmartPhone instanceof Product: true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product

Questions

Why can "SmartPhone" use "$this->name" but not "$this->sku"?
$name is declared as "protected" in "Product" therefore "ElectronicItem" and "SmartPhone" can access it. "$sku" is "private" therefore only "Product" can access it. "SmartPhone" would need to use "getSku()".

When I try to override "getSku()" in "FoodItem" what happens?

PHP Fatal error:  Cannot override final method Product::getSku() in FoodItem.php on line 28

This is because "getSku()" is "final" in "Product" therefore it cannot be overridden/changed in child classes. Therefore when "FoodItem" tries to create its own "getSku()" PHP stops the program.



Q3: Polymorphism (Checkout Payment Methods)

Output:
Amount: GHS 200.00 | Method: MoMo (MTN - 0248049481) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 5984 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total Fees: GHS 10.50
Invalid MoMo caught: Phone must be 10 digits starting with 0.

Questions

How does "checkout()" give a different output based on the object without changing the code?
"checkout()" takes any object that implements "PaymentMethod" and uses "$method->getFee($amount)" and "$method->getName()". At run time PHP sees what object was passed in ("MobileMoney", "CardPayment", "CashPayment", "BankTransfer") and runs the appropriate functions.

What do I need to do to add another payment type e.g. Gift Voucher?
Add a "GiftVoucher.php" file which implements "PaymentMethod" and contains the functions "getName()" and "getFee()". Require this file and add a "new GiftVoucher(...)" to the "$methods" in "index.php". Nothing else needs to be changed (i.e. "PaymentMethod.php", "checkout.php", etc).



Q4: Abstraction (Report Exporters)

Output:
Student,Score
Ama,88
Kwame,76
Esi,92
Records: 3 | Generated on 2026-12-28

Lab 1 Scores
| Student | Score |
| --- | --- |
| Ama | 88 |
| Kwame | 76 |
| Esi | 92 |
Records: 3 | Generated on 2026-12-28

Saved CSV: .../q4-abstraction/output/lab1.csv
Saved MD: .../q4-abstraction/output/lab1.md
Cannot instantiate ReportExporter: Cannot instantiate abstract class ReportExporter

(The files lab1.csv and lab1.md are included in the repo under q4-abstraction/output/)

Questions

Why is "export()" "final" but "formatHeader()" and "formatRow()" "abstract"?
Each report will have the same sequence (header -> row -> footer). By making "export()" "final" this means that the child classes cannot alter this sequence. The "formatHeader()" and "formatRow()" functions are "abstract" meaning the child classes ("CsvExporter" and "MarkdownExporter") have to fill in the details.

What is the purpose of the Interface, Abstract Class and Trait?
- The interface (Exportable) sets the rules – anything that can export must have "export()" and "getFileExtension()". The "saveReport()" function relies only on this.
- The abstract class (ReportExporter) holds the common properties ("$title", "$date") and deals with the common part of the export (footer). It defines the "export()" process.
- The trait (Timestampable) provides a "stamp()" function that "ReportExporter" can use via "use Timestampable;".



AI Usage

I used an AI to help me understand some PHP OOP concepts, make sense of some of the error messages and check my code if there is a better way to write something and then the code output was verified by me.