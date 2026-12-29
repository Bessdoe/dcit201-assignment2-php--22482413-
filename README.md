Name: Bess Edudzi Doe-Dartey
Index Number: 22482413
Link to Repository: https://github.com/Bessdoe/dcit201-assignment2-php--22482413-.git 

The code is run through the Command Line Interface
Run php index.php through your terminal

Expected output for q1-encapsulation
=== 1. Creating StudentRecord & Checking Empty Record ===
ID: 10987654
Name: Ama Mensah
Initial course count: 0
Initial average: 0
Missing course grade: N/A

=== 2. Adding Valid Scores ===
DCIT 201 added: true
MATH 203 added: true
PHYS 205 added: true
Course count: 3
Average: 67.83

=== 3. Rejecting Invalid Scores & Course Codes ===
Score > 100 (105.0) rejected: yes
Score < 0 (-5.0) rejected: yes
Duplicate course (DCIT 201) rejected: yes
Bad format (dcit201) rejected: yes
Bad format (DCIT201) rejected: yes
Bad format (DCIT 2011) rejected: yes

=== 4. Grades & Scores ===
DCIT 201: score=84.5, grade=A
MATH 203: score=76, grade=B+
PHYS 205: score=43, grade=F
STAT 207: score=null, grade=N/A

=== 5. Guardrail Checks (try/catch) ===
PASS (empty name rejected): Student name cannot be empty.
PASS (invalid student ID rejected): Student ID must be exactly 8 digits.
PASS ($scores cannot be accessed from outside): Cannot access private property StudentRecord::$scores
PASS ($studentId cannot be changed): Cannot modify readonly property StudentRecord::$studentId



Expected Output for q2
=== Summaries ===
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-15
Fresh Milk 1L (FD-002) - GHS 28.50 | Expires: 2026-10-01
Desk LED Lamp (EL-104) - GHS 210.00 | Warranty: 12 months
Pixel 9a (PH-301) - GHS 4800.00 | Warranty: 24 months | Storage: 256GB

=== Expiry Checks (today: 2026-12-29) ===
Jasmine Rice 5kg expired? no
Fresh Milk 1L expired? yes

=== Discount on SmartPhone ===
Before: Pixel 9a (PH-301) - GHS 4800.00 | Warranty: 24 months | Storage: 256GB
After 15% discount: Pixel 9a (PH-301) - GHS 4080.00 | Warranty: 24 months | Storage: 256GB

=== Inheritance Checks ===
$phone instanceof SmartPhone: true
$phone instanceof ElectronicItem: true
$phone instanceof Product: true
get_parent_class($phone): ElectronicItem
get_parent_class(ElectronicItem::class): Product

=== Invalid Cases (try/catch) ===
PASS (bad expiry date rejected): Expiry date must be in Y-m-d format.
PASS (invalid discount rejected): Discount percentage must be between 0 and 100.



Expected Output for q3
=== Checkout Results (GHS 200.00 each) ===
Mobile Money (MTN - 0241234567) | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Card ending in 4242 | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Cash | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Bank Transfer (GCB Bank) | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

=== Invalid Mobile Money Test (try/catch) ===
PASS (invalid phone rejected): Phone number must be 10 digits starting with 0.



Expected output for q4
=== CSV Export ===
student_id,name,score
10987654,Ama Mensah,88.5
10987655,Kwame Boateng,74
10987656,Efua Darko,92
# Total records: 3 | Generated on 2026-12-29

=== Markdown Export ===
# DCIT 201 Lab Scores
| student_id | name | score |
| --- | --- | --- |
| 10987654 | Ama Mensah | 88.5 |
| 10987655 | Kwame Boateng | 74 |
| 10987656 | Efua Darko | 92 |

*Total records: 3 | Generated on 2026-12-29*

Saved CSV: output/lab_scores.csv
Saved Markdown: output/lab_scores.md

=== Abstract Class Instantiation Check (try/catch) ===
PASS (ReportExporter cannot be instantiated): Cannot instantiate abstract class ReportExporter


Difference between private and readonly for q1
rivate controls access (only the class itself can read or edit the property), while readonly controls mutation (it can be set once, usually in the constructor, and never reassigned).
• $studentId (public readonly): Anyone can read the ID, but nobody can overwrite it after the object is created.
• $scores (private): Scores change over time and need validation, so outside code shouldn't touch the array directly—only internal methods (like addScore()) can update it safely.


Reason for q2
Why SmartPhone Can Use $this->name but Not $this->sku
In Product:

protected string $name is visible inside Product and inside any subclass (ElectronicItem, SmartPhone, FoodItem). Because SmartPhone inherits from ElectronicItem, which inherits from Product, $this->name is in scope across the whole chain.

private string $sku is strictly scoped to Product itself. Subclasses do not inherit visibility to private properties—even if PHP allocates the backing slot on the object, SmartPhone cannot read or write $this->sku directly (it must use getSku()).

Attempting to Override

class FoodItem extends Product
{
    public function getSku(): string
    {
        return 'OVERRIDE';
    }
    // ...
}


Fatal error: Cannot override final method Product::getSku() in /path/to/FoodItem.php on line ...

q3 reason

checkout(PaymentMethod $method, float $amount) relies on polymorphism through late static/dynamic method dispatch:

The function only knows the PaymentMethod contract (getName() and getFee($amount)).

At runtime, PHP resolves $method->getName() and $method->getFee($amount) on the actual object passed in—not on the parameter type PaymentMethod.

So calling checkout($method, 200.0) runs MobileMoney::getFee() (1% = 2.00), CardPayment::getFee() (2.5% = 5.00), CashPayment::getFee() (0.00), or BankTransfer::getFee() (flat 3.50) from the exact same line inside checkout().


q4 reason
Why export() is final while formatHeader() and formatRow() are abstract
This is the Template Method pattern: the parent class locks down the overall workflow, while subclasses supply the format-specific details.

final public function export(array $rows): Guarantees that every exporter follows the exact same sequence—build the header from the first row's keys, loop through each row, and append the footer with the record count and timestamp. Making it final stops subclasses from accidentally skipping the footer, reordering steps, or breaking the contract expected by saveReport().

abstract protected function formatHeader() and formatRow(): Forces every concrete subclass (CsvExporter, MarkdownExporter) to define how its header and rows look. Because ReportExporter cannot know whether the output is comma-separated values or a Markdown table, leaving these abstract ensures no subclass can be instantiated without implementing them.



I used AI to explain concepts and help me write comments


