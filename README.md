# YSE Views Exposed Form

## Introduction

This module adds a missing label to text filters in Views exposed forms, for
people who use a screen reader.

If an exposed filter has *Expose operator* turned on, Views puts the operator
and the value in a fieldset. The filter's label becomes the legend of the
fieldset, and the text box for the value has no label of its own. This module
gives the text box the label "Text Entry". The label is visually hidden, so the
page looks the same.


## Requirements

- Drupal 11.5 or later, with the Views module
- PHP 8.3 or later


## Installation

Install as you would normally install a contributed Drupal module. For further
information, see
[Installing Drupal Modules](https://www.drupal.org/docs/extending-drupal/installing-drupal-modules).


## Configuration

The module has no settings. It works on the exposed forms of all views.

To use another text, translate "Text Entry" with the Interface Translation
module, or change the form in your own module.


## Which filters are changed

| Filter | *Expose operator* | Label of the value |
|---|---|---|
| Text | On | "Text Entry", hidden (added by this module) |
| Number or date, single value | On | None |
| Autocomplete, such as taxonomy terms | On | None |
| Number or date, minimum and maximum | On or off | Set in the filter's settings |
| Any filter with one box | Off | The filter's label, visible |

The module does not add labels to number, date and autocomplete filters. Leave
*Expose operator* off for these if you can, or add a label in your own module.


## Maintainers

- [slattery](https://github.com/slattery)
