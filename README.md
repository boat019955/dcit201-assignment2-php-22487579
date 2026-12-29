# DCIT 201 Assignment 2: Object-Oriented Programming Principles in PHP 

* **Full name:** Emmanuel Boateng
* **Student ID:** 22487579
* **Repository:** https://github.com/boat019955/dcit201-assignment2-php-22487579
* **AI use:** Claude was used to write and test this code and the README.

## How to run

You need PHP 8.1 or newer, because the code uses enums and readonly properties. It was tested on PHP 8.3. Start each command from the top level of the repository.

| Question | Command |
| --- | --- |
| 1. Encapsulation | `cd q1-encapsulation && php index.php` |
| 2. Inheritance | `cd q2-inheritance && php index.php` |
| 3. Polymorphism | `cd q3-polymorphism && php index.php` |
| 4. Abstraction | `cd q4-abstraction && php index.php` |

## Question 1: Encapsulation

### Output

```
Student: Ama Mensah (10954321)
Average with no scores (expect 0): 0
--- Valid scores ---
DCIT 201, 85 (expect true): true
MATH 223, 72.5 (expect true): true
UGRC 150, 44 (expect true): true
--- Rejected scores ---
Score of 120 (expect false): false
Score of -5 (expect false): false
Duplicate DCIT 201 (expect false): false
Bad code dcit201 (expect false): false
--- Results ---
Score for DCIT 201: 85
Courses (expect 3): 3
Average (expect 67.17): 67.17
Grade for DCIT 201 (expect A): A
Grade for MATH 223 (expect B): B
Grade for UGRC 150 (expect F): F
Grade for STAT 111 (expect N/A): N/A
--- Errors that should be caught ---
Empty name: Name cannot be empty
Short ID: Student ID must be exactly 8 digits
Reading scores: Cannot access private property StudentRecord::$scores
Changing ID: Cannot modify readonly property StudentRecord::$studentId
```

### The difference between private and readonly

`private` controls **who** can use a property. Only code inside the same class can read or change it. The class itself can still change it as often as it likes.

`readonly` controls **how many times** a property can be set. It is given a value once, inside the class, and after that nobody can change it, not even the class itself.

### Why $studentId is public and readonly while $scores is private

Other code often needs to see the student ID, and seeing it does no harm, so it is public. It must never change after the record is created, so it is also readonly.

`$scores` has to change, because courses are added over time, so readonly would not work. Every change must be checked first. Making it private means `addScore()` is the only way in, so a score of 120, a duplicate course or a badly formatted code can never be stored.

## Question 2: Inheritance

### Output

```
--- Summaries ---
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-08-31
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-12-01
Electric Kettle (EL-001) - GHS 180.00 | Warranty: 12 months
Campus Phone X (SP-001) - GHS 2500.00 | Warranty: 24 months | Storage: 128 GB
--- Expiry check for 2026-12-29 ---
FD-001: not expired
FD-002: expired
--- 10% discount on the phone ---
Campus Phone X (SP-001) - GHS 2250.00 | Warranty: 24 months | Storage: 128 GB
New price (expect 2250): 2250
Discount of 150%: Discount must be from 0 to 100
--- A SmartPhone is a Product ---
Phone instanceof Product: true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Why SmartPhone can use $this->name but not $this->sku

`$name` is `protected` in `Product`, so it can be used in `Product` and in every class below it, including `SmartPhone`. `$sku` is `private` in `Product`, so only code written inside `Product` can use it. The phone object still has a SKU, but `SmartPhone` must get it by calling the public method `getSku()`.

### Trying to override getSku() in FoodItem

This method was added to `FoodItem` as a test and then removed:

```php
public function getSku(): string
{
    return "FOOD";
}
```

PHP gave this error:

```
Fatal error: Cannot override final method Product::getSku() in /home/claude/exp-sku/FoodItem.php on line 33
```

`getSku()` is declared `final` in `Product`. A final method is inherited but cannot be replaced by a subclass, so PHP stops before running any of the program. This guarantees that every product reports its real stock code.

## Question 3: Polymorphism

### Output

```
--- Checkout ---
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 1111 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (Campus Bank) | Fee: GHS 3.50 | Total: GHS 203.50
--- Total fees ---
Total (expect 2.00 + 5.00 + 0.00 + 3.50 = 10.50): GHS 10.50
--- Invalid mobile money number ---
Caught: Phone number must be 10 digits starting with 0
```

### How checkout() gives different results without changing

`checkout()` only knows that it has been given a `PaymentMethod`, so it knows the object has `getName()` and `getFee()`. When it calls `$method->getFee($amount)`, PHP runs the version that belongs to the actual object. A `CardPayment` works out 2.5%, `CashPayment` returns 0 and `BankTransfer` returns 3.50. The decision is made by the object, not by `checkout()`.

### Supporting a gift voucher

**What to add:** one new class, `GiftVoucher`, that implements `PaymentMethod` with its own `getName()` and `getFee()`. The program that uses it would then create a `GiftVoucher` object.

**What would not change:** `checkout()`, the `PaymentMethod` interface and the four existing payment classes.

## Question 4: Abstraction

### Output

```
--- CsvExporter ---
Student ID,Name,Lab Score
10954321,"Mensah, Ama",18
10967890,"Boateng, Kofi",15.5
10971122,"Owusu, Yaw",12

Records: 3. Generated on 2026-12-29
Saved to: output/lab-scores.csv

--- MarkdownExporter ---
# DCIT 201 Lab Scores

| Student ID | Name | Lab Score |
| --- | --- | --- |
| 10954321 | Mensah, Ama | 18 |
| 10967890 | Boateng, Kofi | 15.5 |
| 10971122 | Owusu, Yaw | 12 |

Records: 3. Generated on 2026-12-29
Saved to: output/lab-scores.md

--- Creating a ReportExporter directly ---
Caught: Cannot instantiate abstract class ReportExporter
```

The saved files are in `q4-abstraction/output`.

### Why export() is final while formatHeader() and formatRow() are abstract

`export()` holds the steps that are the same for every report: header, rows, footer. It is final so that no exporter can skip a step or change the order.

`formatHeader()` and `formatRow()` are the parts that differ. `ReportExporter` cannot know how to write them, because CSV and Markdown look different. Making them abstract forces every exporter to supply its own version.

### The interface, the abstract class and the trait

| Part | Role in this solution |
| --- | --- |
| Interface `Exportable` | A promise with no code. It says what an exporter can do. `saveReport()` depends only on this, so it can save any kind of export. |
| Abstract class `ReportExporter` | A half finished class. It holds the shared title, date and `export()` steps, and leaves the formatting to its subclasses. |
| Trait `Timestampable` | A small piece of reusable code. `stamp()` could be used in any class, even one that has nothing to do with reports. |

## Implementation notes

1. In Question 1, the constructor calls `setName()`, so the name is trimmed and checked when the record is created too.
2. In Question 2, dates in Y-m-d format sort correctly as text, so `isExpired()` compares them directly. An item is still good on its expiry date.
3. In Question 2, `applyDiscount()` also rejects a percentage outside 0 to 100. The brief does not ask for this, but it stops a price from going below zero.
4. In Question 4, a CSV value that contains a comma, such as `Mensah, Ama`, is put in quotes so that a spreadsheet keeps it in one column.
