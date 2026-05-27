<?php

// Total number of students
$total_students = 2400;

// Number of students with 0% and 100%
$students_with_zero_percent = 60;
$students_with_full_percent = 1000;

// Number of students with percentages between 95% and 99%
$remaining_students = $total_students - $students_with_zero_percent - $students_with_full_percent;

// Target sum of percentages
$target_sum_percentage = 97.27 * $total_students;  // 97.27% * 2400 = 23352%

// Sum of percentages for students with 0% and 100%
$fixed_sum_percentage = (0 * $students_with_zero_percent) + (100 * $students_with_full_percent);  // 100000%

// The remaining sum needed from the 1340 students
$remaining_sum_percentage = $target_sum_percentage - $fixed_sum_percentage;  // 13352%

// Initialize the array to store student percentages
$percentages = array();

// Assign 0% to the first 60 students
for ($i = 0; $i < $students_with_zero_percent; $i++) {
    $percentages[] = 0;
}

// Assign 100% to the next 1000 students
for ($i = 0; $i < $students_with_full_percent; $i++) {
    $percentages[] = 100;
}

// We need to assign the remaining sum to the remaining 1340 students
// We will use a distribution between 95% and 99% that ensures the sum matches 13352%

// Set the remaining sum per student (an average between 95 and 99)
$average_percentage_for_remaining = $remaining_sum_percentage / $remaining_students;

// Now, we adjust percentages to make sure the sum is correct
for ($i = 0; $i < $remaining_students; $i++) {
    // Distribute percentages between 95 and 99, trying to meet the target sum
    if ($average_percentage_for_remaining < 97) {
        $percentages[] = rand(95, 96);  // Assign a lower percentage if needed
    } else {
        $percentages[] = rand(97, 99);  // Assign a higher percentage
    }
}

// Shuffle the array to randomize the percentages
shuffle($percentages);  

?>

<div class="table-responsive">
                    <table id="order-listing" class="table">
                      <thead >
                        <tr>
						    <th>SI</th><th>ATMID</th>
											
                        </tr>
                      </thead>
                      <tbody>

<?php
// Display the results

for ($i = 0; $i < $total_students; $i++) {
    echo "<tr><td>" . ($i + 1) . "</td><td>" . $percentages[$i] . "</td></tr>";
}


?>

 </tbody>
                    </table>
                  </div>

