# Question 4: Report Exporters

Run: `php index.php`

## Why export() is final, and the format methods abstract
`export()` holds the steps every report follows: header, rows, footer. `final` stops a subclass from changing that order. `formatHeader()` and `formatRow()` are `abstract` because the parent cannot know how each format looks, so every subclass must supply them. This is called the Template Method pattern.

## Interface vs abstract class vs trait
| | Role here | Key point |
|---|---|---|
| Interface `Exportable` | A contract: what an exporter can do | No shared code. `saveReport()` accepts anything that implements it |
| Abstract class `ReportExporter` | A shared base: common data and the export steps | Cannot be instantiated. A class can extend only one |
| Trait `Timestampable` | Reusable code: the `stamp()` method | Not a type. Any unrelated class can `use` it |
