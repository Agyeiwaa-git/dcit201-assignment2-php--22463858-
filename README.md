Full name: LUKEISHIA OSEI AGYEIWAA
Student ID: 22463858
Repository:https://github.com/Agyeiwaa-git/dcit201-assignment2-php--22463858-

This repository contains all the files and folders for Assignment 2 (PHP) given on Sakai.

How to run

You need PHP 8.1 or later. From the top level of the repository:

Question Commands
1 cd q1 then php index.php
2 cd q2 then php index.php
3 cd q3 then php index.php
4 cd q4 then php index.php

Run cd .. to return to the top level before the next question.

Question 1: Encapsulation (Student Academic Record)
Output
text
Student: Ama Mensah (12345678)

Valid scores
DCIT 201 (85): added
MATH 223 (72.5): added
DCIT 203 (49): added

Invalid scores
DCIT 205 (105): rejected
DCIT 201 (90): rejected
dcit201 (60): rejected

Courses: 3
Average: 68.83

DCIT 201 grade: A
MATH 223 grade: B
DCIT 203 grade: E
DCIT 211 grade: N/A

Protection tests
Empty name: Name cannot be empty.
Read scores: Cannot access private property StudentRecord::$scores
Change ID: Cannot modify readonly property StudentRecord::$studentId
private vs readonly

private controls who can access a property: only code inside the class. The class can still change it as often as it likes.

readonly controls how often a property can be written: once, from inside the class. After that nobody can change it, not even the class itself.

Why $studentId is public readonly but $scores is private

$studentId never changes after the record is created, and other code needs to read it. public allows reading without a getter, and readonly stops any change.

$scores must change as courses are added, so it cannot be readonly (adding to a readonly array is an error). It is private so that every new score has to go through addScore(), which checks the course code, the range and duplicates.

Question 2: Inheritance (Campus Shop Products)
Output
text
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-12-31
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-01-15
Electric Kettle (EL-001) - GHS 180.00, 12 months warranty
Galaxy A15 (PH-001) - GHS 2,200.00, 24 months warranty, 128GB storage

Expiry check (2026-12-28)
FD-001: not expired
FD-002: expired

After 10% discount
Galaxy A15 (PH-001) - GHS 1,980.00, 24 months warranty, 128GB storage

Is the SmartPhone a Product?
bool(true)
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
Why SmartPhone can use $this->name but not $this->sku

$name is protected, so it is visible in Product and in every class that inherits from it. SmartPhone extends ElectronicItem, which extends Product, so it can use $this->name.

$sku is private, so only code written inside Product can access it. The value is still stored in every SmartPhone object, but the subclass must read it with getSku().

Overriding getSku() in FoodItem

I added this to FoodItem:

php
public function getSku(): string
{
return "X";
}

PHP stopped with:

PHP Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line 17

getSku() is declared final in Product, which means subclasses inherit it but cannot replace it. This guarantees that every product returns its SKU the same way. The error appears when PHP loads the class, before any of the test code runs.

Question 3: Polymorphism (Checkout Payment Methods)
Output
text
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1111 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total fees: GHS 10.50

Rejected: Phone number must be 10 digits starting with 0.
How checkout() gives different results

checkout() accepts any object that implements PaymentMethod. It only calls getName() and getFee(). Each class writes these methods its own way, and PHP runs the version belonging to the object that was passed in. So the result changes with the object while the code in checkout() stays the same. This is polymorphism.

Adding a gift voucher

Add:

a new class, for example GiftVoucher implements PaymentMethod, with its own getName() and getFee()
in index.php, a require_once for the file and a GiftVoucher object in the array, to test it

No change is needed to checkout(), the PaymentMethod interface, the four existing classes or the Network enum.

Question 4: Abstraction (Report Exporters)
Output
text
ID,Name,Score
10000001,Ama Mensah,85
10000002,Kofi Boateng,72
10000003,Efua Owusu,64
Records: 3. Generated on 2026-12-28

Saved to: .../q4/output/lab_scores.csv

# Lab Scores

| ID       | Name         | Score |
| -------- | ------------ | ----- |
| 10000001 | Ama Mensah   | 85    |
| 10000002 | Kofi Boateng | 72    |
| 10000003 | Efua Owusu   | 64    |

Records: 3. Generated on 2026-12-28

Saved to: .../q4/output/lab_scores.md

Error: Cannot instantiate abstract class ReportExporter
Why export() is final but formatHeader() and formatRow() are abstract

The steps are the same for every report: header, rows, footer. export() holds those steps and is final, so no subclass can change their order or skip one.

The formatting is different for each file type, and ReportExporter cannot know how to do it. formatHeader() and formatRow() are abstract, so every concrete subclass must write its own. This is the Template Method pattern.

Interface, abstract class and trait
Interface (Exportable) says what an exporter can do, with no code. saveReport() depends only on this, so it works with any class that implements it.
Abstract class (ReportExporter) is a partly finished exporter. It holds the shared data (title, date) and shared code (export(), the footer) and leaves the formatting to subclasses. It cannot be instantiated.
Trait (Timestampable) is a reusable piece of code. Any class can use it without inheriting from a particular parent. It adds stamp() but is not a type, so it cannot be used as a parameter type.

Use of AI tools

I acknowledge that I used Claude as an AI assistance tool during this assignment. It helped me understand some programming concepts, identify and correct errors in my code, and clarify certain instructions. However, I reviewed, tested, and made adjustments to the code myself to ensure that I understood how it works. The final submission reflects my own understanding and effort.
