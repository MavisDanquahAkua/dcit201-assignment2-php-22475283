# DCIT201 – PHP Object-Oriented Programming Assignment 2

**Student Name:** Mavis Akua Danquah

**Student ID:** 22475283

**Course:** DCIT201 – Programming

**Assignment:** Assignment 2 – Object-Oriented Programming in PHP

**GitHub Repository:** https://github.com/MavisDanquahAkua/dcit201-assignment2-php-22475283

## Project Description

This project demonstrates the four main principles of Object-Oriented Programming (OOP) using PHP:

1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction

Each question is organised in its own folder and contains PHP files demonstrating the required concepts.

## Project Structure

- `q1-encapsulation/` – Student Academic Record
- `q2-inheritance/` – Product Inheritance System
- `q3-polymorphism/` – Payment System
- `q4-abstraction/` – Report Exporters
- `README.md` – Assignment documentation

## How to Run the Programs

PHP 8.1 or later is required.

Open a terminal inside the relevant question folder and run:

**Question 1**
```bash
php index.php
```

**Question 2**
```bash
php index.php
```

**Question 3**
```bash
php index.php
```

**Question 4**
```bash
php index.php
```

Question 4 also creates CSV and Markdown report files in its `output` folder when executed.





### Question 1: Encapsulation

**Difference between private and readonly**

`private` means that a property can only be accessed directly inside the class where it was declared. Other parts of the program cannot access it directly.

`readonly` means that a property can only be assigned once. After it has been initialized, its value cannot be changed.

**Why is studentId public and readonly while scores is private?**

The student ID is public and readonly because it should be accessible whenever we need to identify a student, but it must not be changed after the record is created.

The scores property is private because scores should not be changed directly from outside the class. They must be added through the `addScore()` method, which checks that the course code and score are valid. This protects the student's academic record.






### Question 2: Inheritance

**Why can SmartPhone use `$this->name` but not `$this->sku`?**

SmartPhone can access `$this->name` because the name property is protected in the Product class. Protected properties can be accessed by the parent class and its child classes.

However, `$this->sku` is private. This means it can only be accessed directly inside the Product class. SmartPhone must use the public `getSku()` method to obtain the SKU.

**Why can't getSku() be overridden in FoodItem?**

The `getSku()` method is declared as final in the Product class. The final keyword prevents child classes from overriding that method.

When I tried to override `getSku()` in FoodItem, PHP produced a fatal error because a final method cannot be overridden.

The error is similar to:

`Fatal error: Cannot override final method Product::getSku()`

This helps protect important methods from being changed by child classes.

**Note:** The `getSummary()` method is not final because the assignment also requires the subclasses to extend its functionality.





### Question 3: Polymorphism

**How does checkout() give a different result for each object although its code never changes?**

The checkout() function accepts any object that implements the PaymentMethod interface. Each payment class has its own implementation of getName() and getFee().

When checkout() is called, PHP automatically uses the methods belonging to the particular object passed to it.

For example, Mobile Money charges 1%, Card Payment charges 2.5%, Cash has no fee, and Bank Transfer charges GHS 3.50.

This is polymorphism because the same function works with different payment objects and produces different results.

**How can a new payment type such as a gift voucher be added?**

To support a gift voucher, I would create a new GiftVoucher class that implements the PaymentMethod interface. I would then write its own getName() and getFee() methods and add its object to the payments array.

I would not need to change the existing checkout() function or rewrite the other payment classes. This makes the program easier to extend.





### Question 4: Abstraction

**Why is export() final while formatHeader() and formatRow() are abstract?**

The export() method is final because it controls the main steps of generating a report. It prepares the header, processes each row and adds the footer. Making it final prevents child classes from changing this process.

The formatHeader() and formatRow() methods are abstract because different exporters need to format their information differently. The CSV exporter uses commas, while the Markdown exporter uses headings and tables. Each child class must provide its own implementation.

**Compare the interface, abstract class and trait.**

- **Interface:** Exportable defines the methods that every exporter must have. It ensures that different exporters follow the same structure.
- **Abstract class:** ReportExporter provides shared properties and methods and controls the export process. It also requires child classes to implement the formatting methods.
- **Trait:** Timestampable provides the stamp() method, which can be reused by the report exporter without needing another parent class.

These three features help organise the code, reduce repetition and make it easier to create different report formats.




## AI Use Statement

I used ChatGPT as an AI assistance tool to help me understand the assignment requirements, develop and explain PHP code, organise the project files, and prepare the README documentation. I reviewed the provided code and explanations as part of my learning process.



## Sample Program Outputs

### Question 1: Encapsulation

```text
===== STUDENT ACADEMIC RECORD =====

Student ID: 22475283
Student Name: Mavis Akua Danquah

----- Adding Course Scores -----
bool(true)
bool(true)
bool(true)

----- Testing Invalid Scores -----
bool(false)

----- Testing Duplicate Course -----
bool(false)

----- Testing Invalid Course Code -----
bool(false)

----- Academic Summary -----
Number of Courses: 3
Average Score: 76

----- Student Grades -----
DCIT 201 Grade: A
DCIT 202 Grade: B+
DCIT 203 Grade: C+
DCIT 205 Grade: N/A

----- Testing Empty Name -----
Error: Student name cannot be empty.

----- Testing Private Scores -----
Access denied: Scores are private.

----- Testing Readonly Student ID -----
Access denied: Student ID cannot be changed.
```



### Question 2: Inheritance

**Expected Sample Output**

```text
===== CAMPUS SHOP PRODUCTS =====

----- PRODUCT SUMMARIES -----
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2026-06-15
Peak Milk (FD-002) - GHS 25.00 | Expiry Date: 2027-12-30
HP Laptop (EL-001) - GHS 4,500.00 | Warranty: 24 months
Samsung Galaxy (SP-001) - GHS 3,500.00 | Warranty: 12 months | Storage: 256GB

----- FOOD EXPIRY CHECK -----
Jasmine Rice expired: Yes
Peak Milk expired: No

----- SMARTPHONE DISCOUNT -----
Original Price: GHS 3,500.00
Price after 10% discount: GHS 3,150.00
Samsung Galaxy (SP-001) - GHS 3,150.00 | Warranty: 12 months | Storage: 256GB

----- INHERITANCE CHECK -----
Is SmartPhone an instance of Product? bool(true)
Is SmartPhone an instance of ElectronicItem? bool(true)
SmartPhone parent class: ElectronicItem

----- SKU CHECK -----
Phone SKU: SP-001

===== TESTING COMPLETED =====
```

*Note: The expiry check assumes the program is run on 28 December 2026.*




### Question 3: Polymorphism

**Expected Sample Output**

```text
===== ONLINE CHECKOUT SYSTEM =====

----- PAYMENT DETAILS -----
Amount: GHS 200.00 | Method: Mobile Money (MTN) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 3456 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

----- TOTAL PAYMENT FEES -----
Total Fees: GHS 10.50

----- INVALID PHONE NUMBER TEST -----
Error: Phone number must be 10 digits and start with 0.

===== TESTING COMPLETED =====
```



### Question 4: Abstraction

**Expected Sample Output**

```text
===== STUDENT REPORT EXPORTER =====

----- CSV REPORT -----

Student Name,Student ID,Course,Score
Ama Mensah,22475281,DCIT 201,85
Kojo Asante,22475282,DCIT 201,72
Mavis Danquah,22475283,DCIT 201,90
Total records: 3
Generated on 2026-12-28

CSV file saved to: output/student_scores.csv

----- MARKDOWN REPORT -----

# Student Lab Scores
| Student Name | Student ID | Course | Score |
| --- | --- | --- | --- |
| Ama Mensah | 22475281 | DCIT 201 | 85 |
| Kojo Asante | 22475282 | DCIT 201 | 72 |
| Mavis Danquah | 22475283 | DCIT 201 | 90 |

**Total records:** 3

Generated on 2026-12-28

Markdown file saved to: output/student_scores.md

----- ABSTRACT CLASS TEST -----
Error: ReportExporter is abstract and cannot be instantiated directly.

===== TESTING COMPLETED =====
```


## Project Learning Outcome

Through this assignment, I gained practical experience in applying the four principles of Object-Oriented Programming in PHP. I learned how to protect class properties using encapsulation, reuse code through inheritance, apply polymorphism using interfaces, and organise common behaviour through abstraction, abstract classes and traits.



## Submission Information

This repository contains the PHP source files, documentation and report output files for all four questions of DCIT201 Assignment 2.

The project is organised into four separate folders to make each OOP concept easy to identify and review.

**Repository:** https://github.com/MavisDanquahAkua/dcit201-assignment2-php-22475283
