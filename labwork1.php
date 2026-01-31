<!DOCTYPE html> <!-- a declaration , tells the web browser that the file is written in HTML5 -->
<html>
    <head>
        <title>GPA Calculator</title> <!-- the tab name -->

        <!-- controls how the webpage looks -->
        <style>
            body { font-family: Georgia, serif; padding: 20px; background:#f7f7f7; }
            h1 { color: rgb(117, 43, 117); }
            table { background: rgb(237, 197, 244); border: 2px solid #3b0063; }
            th, td { border: 1px solid #3b0063; text-align: center; padding: 5px; }
            th { background:rgb(148, 115, 154); color: white; }
            tfoot td { font-weight: bold; background: rgb(148, 115, 154); color: white; }
            
        </style>
    </head>

    <body>
        <h1><b>GPA Calculator</b></h1>

        <?php
                define('DECIMALS', 2); // constant , for rounding numbers ( always rounds to 2 decimal places )

                /* calculate the total grade points and credit hours
                    for GPA calculation */
                $totalCreditHours = 2 + 2;
                $totalGradePoints = (3.33*2) + (3.67*2);

                $gpa = $totalGradePoints / $totalCreditHours;
            ?>


           <!-- GPA table -->
        <table >

            <tr>
                <td colspan = '5' > 
                    <?php
                        // string variables
                        $studentName = 'IZZDIANI BINTI MOHD AZWAN';
                        $studentID = '52101324208';

                        echo 'name : '. $studentName . ' ( ' . $studentID . ' )'; // concatenation
                        ?>
                </td>
            </tr>

            <tr>
                <th>Course</th>
                <th>Grade</th>
                <th>Grade Point</th>
                <th>Credit Hours</th>
                <th>Grade Point x Credit Hours</th>
            </tr>

            <tr>
                <td>Interpersonal Skills</td>
                <td>B+</td>
                <td>3.33</td>
                <td>2</td>
                <td><?= number_format(3.33 *2, 2) ?></td>
            </tr>

            <tr>
                <td>Amalan Islam di Malaysia</td>
                <td>A-</td>
                <td>3.67</td>
                <td>2</td>
                <td><?= number_format(3.67 *2, 2) ?></td>
            </tr>

            <tr>
                <td>Kor Siswa Siswi Pertahanan Awam</td>
                <td>S</td>
                <td>-</td>
                <td>-</td>
                <td>-</td>
            </tr>

            <!-- table footer -->
            <tfoot>
                <tr>
                    <td colspan = '3' > Total Credit Hours </td>
                    <td><?= $totalCreditHours ?></td>
                    <td><?= number_format($totalGradePoints, DECIMALS) ?></td>
                </tr>

                <tr>
                    <td colspan = '4' > Final GPA</td>
                    <td><?= number_format($gpa, DECIMALS) ?></td>
                </tr>
            </tfoot>
        </table>

    </body>
</html>               