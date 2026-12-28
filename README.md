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

# OUTPUT FOR q1-encapsulation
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




