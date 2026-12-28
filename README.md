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
