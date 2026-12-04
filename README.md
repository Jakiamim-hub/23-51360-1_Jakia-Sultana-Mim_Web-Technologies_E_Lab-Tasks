# Web Technologies Lab Tasks

| | |
|---|---|
| **Name** | Jakia Sultana Mim |
| **ID** | 23-51360-1 |
| **Course** | Web Technologies |
| **Section** | E |

## Task List

| Folder | Task | Topic | Technologies |
|---|---|---|---|
| [LT1](LT1) | Mid Lab Task 1 | Table layout using `rowspan` and `colspan` | HTML |
| [LT2](LT2) | Mid Lab Task 2 | Styled registration form | HTML, CSS |
| [LT3](LT3) | Mid Lab Task 3 | Tech Fest 2026 registration: add up to 3 events, then view a summary with the total fee | HTML, CSS, JavaScript |
| [LT4](LT4) | Mid Lab Task 4 | City Gym Membership form with input validation and fee calculation | HTML, CSS, JavaScript |
| [LT5_FLT1](LT5_FLT1) | Final Lab Task 1 | Change password page using sessions and a database | PHP, MySQL |

Output screenshots and related documents are included in the task folders.

## How to Run

Clone the repository:

```bash
git clone https://github.com/Jakiamim-hub/23-51360-1_Jakia-Sultana-Mim_Web-Technologies_E_Lab-Tasks.git
```

**LT1 to LT4:** open the HTML file in a web browser.

- LT1: `LT1/LT1.html`
- LT2: `LT2/lab.html`
- LT3: `LT3/index.html`
- LT4: `LT4/index.html`

**LT5_FLT1:** this folder contains `changepass.php`. The rest of the PHP code, including `db.php`, `login.php`, `dashboard.php` and the `student` table (in `un1.sql`), is in a separate repository: [web-technologies_final-lab](https://github.com/Jakiamim-hub/web-technologies_final-lab).
 
To run the final lab project (with XAMPP):
 
1. Copy the files from that repository into a folder inside `htdocs`.
2. Start Apache and MySQL.
3. In phpMyAdmin, create a database named `un1` and import `un1.sql`.
4. Open `login.php` through `localhost`.