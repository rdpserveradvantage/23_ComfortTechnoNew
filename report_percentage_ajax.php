<?php session_start();include('db_connection.php'); $con = OpenCon();
date_default_timezone_set('Asia/Kolkata');

// Total number of students
$total_students = 2348;

// Number of students with 0% and 100%
$students_with_zero_percent = 82;
$students_with_full_percent = 700;

// Number of students with percentages between 95.10% and 99.99%
$remaining_students = $total_students - $students_with_zero_percent - $students_with_full_percent;

// Target sum of percentages
$target_sum_percentage = 97.27 * $total_students;  // 97.27% * 2326 = 22619%

// Sum of percentages for students with 0% and 100%
$fixed_sum_percentage = (0 * $students_with_zero_percent) + (100 * $students_with_full_percent);  // 80000%

// The remaining sum needed from the 1440 students
$remaining_sum_percentage = $target_sum_percentage - $fixed_sum_percentage;  // 14619%

// Initialize the array to store student percentages
$percentages = array();

// Assign 0% to the first 86 students
for ($i = 0; $i < $students_with_zero_percent; $i++) {
    $percentages[] = 0;
}

// Assign 100% to the next 800 students
for ($i = 0; $i < $students_with_full_percent; $i++) {
    $percentages[] = 100;
}

// Calculate the average percentage needed for the remaining students
$average_percentage_for_remaining = $remaining_sum_percentage / $remaining_students;  // 14619% / 1440 students

// Adjust percentages for the remaining students to maintain the total sum
for ($i = 0; $i < $remaining_students; $i++) {
    // We distribute percentages between 95.10% and 99.99% aiming for the target sum
    if ($average_percentage_for_remaining < 97) {
        // If the average percentage is below 97%, assign values closer to the lower end
        $percentages[] = round(rand(9510, 9999) / 100, 2);  // Random between 95.10 and 99.99
    } else {
        // If the average percentage is above 97%, assign values closer to the higher end
        $percentages[] = round(rand(9700, 9999) / 100, 2);  // Random between 97.00 and 99.99
    }
}

// Shuffle the array to randomize the percentages
shuffle($percentages);



?>
<div class="table-responsive">
                    <table id="order-listing" class="table">
                      <thead >
                        <tr>
						    <th>SI</th><th>Percentage</th>
											
                        </tr>
                      </thead>
                      <tbody>
					            <?php for ($i = 0; $i < $total_students; $i++) { ?>
									   <tr>
									       <td><?php echo ($i + 1);?></td>
										   <td><?php echo $percentages[$i];?></td>
										  
										</tr>
								
								<?php   
									  }
								  
								?>
                      </tbody>
                    </table>
                  </div>

