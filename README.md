# VN Expert

A WordPress plugin that adds a profile element for team members, speakers and experts to the UX Builder, for sites built with the [Flatsome](https://uxthemes.com) theme.

## Features

- **VN Expert** element: label, name, job title and biography on one side, photo on the other. The columns stack on mobile.
- Shortens a biography longer than 120 words and adds a link that opens the full profile in a lightbox.
- Padding options with separate values for desktop, tablet and mobile.
- CSS class and visibility options.
- Also works as a shortcode.

## Requirements

- WordPress
- Flatsome theme, active. The profile is rendered with Flatsome shortcodes and functions.

## Installation

1. Download this repository and place it in `wp-content/plugins/vn-expert`.
2. Activate **VN Expert** from the Plugins screen.

## Usage

### UX Builder

1. Open a page in the UX Builder.
2. Add **VN Expert** from the Content category.
3. Fill in the options and write the biography inside the element.

### Shortcode

```
[vn_expert speaker="Lead instructor" name="Jane Doe" jobtitle="Business Manager" image="123"]
Biography goes here.
[/vn_expert]
```

| Attribute | Default | Description |
| --- | --- | --- |
| `speaker` | `Giảng viên chính` | Label above the name |
| `name` | | Name |
| `jobtitle` | | Job title |
| `image` | | Attachment ID or image URL |
| `padding` | `6rem 0px 2rem 0px` | Padding of the text column on desktop |
| `padding__md` | `2rem 0px 1rem 0px` | Padding on tablet |
| `padding__sm` | | Padding on mobile |
| `class` | `is-large` | CSS class |
| `visibility` | | A Flatsome visibility class such as `hide-for-small` |

### Good to know

- The name is yellow in the profile and dark green in the lightbox. These colors are set in the code, not in the options.
- The default label (`Giảng viên chính`, "Lead instructor") and the link to the full profile (`Xem thêm chi tiết`, "View more details") are in Vietnamese.

## Changelog

### 2.2.1

- Security fix: escape shortcode output. Updating is recommended.
- Fix a fatal error when Flatsome is not active.

### 2.2.0

- Keep the HTML valid when a long biography is shortened.

### 2.1.0 to 2.1.2

- Fix the profile layout and the color of the name.

### 2.0.0

- Shorten long biographies and show the full profile in a lightbox.

### 1.0.1

- Remove the unused style option.

### 1.0.0

- Initial release.

## Author

Hoang Nam (https://github.com/vannamhh)

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).
