<?php
// index.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Students Project Dashboard</title>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body { font-family: Arial,sans-serif; background: #f4f6f8; padding: 20px; }
h1 { text-align:center; color:#4e73df; margin-bottom:15px; }
table { width:100%; border-collapse: collapse; margin-top: 20px; }
th, td { padding:8px; text-align:center; border:1px solid #ccc; }
th { background:#4e73df; color:white; }
.btn { display:inline-block; margin:5px; padding:10px 15px; text-decoration:none; color:white; background:#4e73df; border-radius:6px; cursor:pointer; }
.present { background:#6c5ce7; color:white; }
.participate { background:#fd7f6f; color:white; }
.row-green { background:#d0f0c0; } 
.row-yellow { background:#fff9c4; }
.row-red { background:#f8d7da; }
.calc-btn { margin:5px 5px; padding:10px 18px; background:#4e73df; color:white; border:none; cursor:pointer; border-radius:6px; }
#reportSection { max-width:600px; margin:30px auto; text-align:center; }
#dashboardMenu { text-align:center; margin-bottom:20px; }
#controlButtons { text-align:center; margin:20px 0; }

.btn-github {
    display:inline-block;
    margin:5px;
    padding:10px 15px;
    text-decoration:none;
    color:white;
    background:#333; /* GitHub dark gray */
    border-radius:6px;
    cursor:pointer;
}
.btn-github:hover {
    background:#24292e; /* Darker on hover */
}

</style>
</head>
<body>
<!-- Repository Link -->
<div style="text-align:center; margin-bottom:15px;">
    <a class="btn-github" href="https://github.com/SaraAribi/students_project" target="_blank">
        🔗 GitHub Repository
    </a>
</div>

<h1>Students Project Dashboard</h1>

<!-- Dashboard Menu -->
<div id="dashboardMenu">
    <a class="btn" href="add_student.php">Add Student</a>
    <a class="btn" href="list_students.php">List Students</a>
    <a class="btn" href="update_student.php">Update Student</a>
    <a class="btn" href="delete_student.php">Delete Student</a>
    <a class="btn" href="take_attendance.php">Take Attendance</a>
    <a class="btn" href="create_session.php">Create Session</a>
    <a class="btn" href="close_session.php">Close Session</a>
    <a class="btn" href="test_connection.php">Test DB Connection</a>
<a class="btn-github" href="https://github.com/SaraAribi/students_project" target="_blank">GitHub</a>
</div>


<!-- Add Student Form -->
<form id="addStudentForm" style="max-width:500px;margin:0 auto 20px auto;background:#fff;padding:15px;border-radius:8px;box-shadow:0 4px 10px rgba(0,0,0,0.1);">
    <h3>Add New Student</h3>
    <label>Full Name:</label>
    <input type="text" id="fullname" placeholder="John Doe" required>
    <label>Matricule:</label>
    <input type="text" id="matricule" placeholder="1001" required>
    <label>Group:</label>
    <input type="text" id="group_id" placeholder="G1" required>
    <button type="submit" class="calc-btn">Add Student</button>
    <div id="addSuccess" style="color:green;display:none;margin-top:10px;">✅ Student added successfully!</div>
</form>

<!-- Control Buttons -->
<div id="controlButtons">
    <button class="calc-btn" onclick="calculate()">Calculate Results</button>
    <button class="calc-btn" onclick="sortTable(15,true)">Sort by Absences ↑</button>
    <button class="calc-btn" onclick="sortTable(16,false)">Sort by Participation ↓</button>
    <button class="calc-btn" onclick="highlightExcellent()">Highlight Excellent Students</button>
    <button class="calc-btn" onclick="resetColors()">Reset Colors</button>
</div>

<!-- Students Table -->
<table id="table">
<thead>
<tr>
<th>Full Name</th>
<th>Matricule</th>
<th>Group</th>
<th>S1</th><th>S2</th><th>S3</th><th>S4</th><th>S5</th><th>S6</th>
<th>P1</th><th>P2</th><th>P3</th><th>P4</th><th>P5</th><th>P6</th>
<th>Absences</th>
<th>Participation</th>
<th>Message</th>
</tr>
</thead>
<tbody></tbody>
</table>

<!-- Report Section -->
<div id="reportSection" style="display:none;">
<h3>Attendance Summary</h3>
<div id="reportSummary"></div>
<canvas id="attendanceChart" width="400" height="200"></canvas>
</div>

<script>
// --- All JS functions from your previous code remain unchanged ---
let students = [];
let chartInstance = null;

function loadStudents() {
    $.getJSON('students.php', function(data) {
        students = data;
        renderTable();
        loadAttendance();
    });
}

function renderTable() {
    const tbody = $('#table tbody'); tbody.empty();
    students.forEach(s => {
        let row = `<tr>
            <td>${s.fullname}</td>
            <td>${s.matricule}</td>
            <td>${s.group_id}</td>`;
        for(let i=0;i<6;i++) row += `<td><button class="btn" data-type="s"></button></td>`;
        for(let i=0;i<6;i++) row += `<td><button class="btn" data-type="p"></button></td>`;
        row += `<td></td><td></td><td class="msg"></td></tr>`;
        tbody.append(row);
    });
    attachButtonListeners();
    calculate();
}

function loadAttendance() {
    const today = new Date().toISOString().slice(0, 10);
    $.getJSON(`attendance.php?date=${today}`, function(attData){
        attData.forEach(att => {
            const student = students.find(s => s.id == att.student_id);
            if (!student) return;
            const row = $('#table tbody tr').filter(function(){ return $(this).find('td:eq(0)').text() === student.fullname; });
            if (att.status === 'present') row.find('td:eq(3) button').addClass('present').text('✓');
        });
        calculate();
    });
}

function attachButtonListeners() {
    $('#table button').off('click').on('click', function(){
        const type = $(this).data('type');
        if(type==='s') $(this).toggleClass('present').text($(this).hasClass('present') ? '✓' : '');
        if(type==='p') $(this).toggleClass('participate').text($(this).hasClass('participate') ? '✓' : '');
        calculate();
    });
}

function calculate() {
    $('#table tbody tr').each(function() {
        let absences = 0, participation = 0;
        $(this).find('td').slice(3,9).each(function(){ if(!$(this).find('button').hasClass('present')) absences++; });
        $(this).find('td').slice(9,15).each(function(){ if($(this).find('button').hasClass('participate')) participation++; });
        $(this).find('td:eq(15)').text(absences);
        $(this).find('td:eq(16)').text(participation);
        $(this).removeClass('row-green row-yellow row-red');
        let msg='', cls='';
        if(absences<3){ cls='row-green'; msg='Good attendance – Excellent participation'; }
        else if(absences<=4){ cls='row-yellow'; msg='Warning – attendance low'; }
        else { cls='row-red'; msg='Excluded – too many absences'; }
        $(this).addClass(cls).find('td:eq(17)').text(msg);
    });
    showReport();
}

function sortTable(columnIndex, ascending=true){
    const tbody = $('#table tbody'); const rows = tbody.find('tr').get();
    rows.sort(function(a,b){
        const A = parseInt($(a).find('td').eq(columnIndex).text())||0;
        const B = parseInt($(b).find('td').eq(columnIndex).text())||0;
        return ascending ? A-B : B-A;
    });
    $.each(rows, function(idx,row){ tbody.append(row); });
}

function highlightExcellent(){
    $('#table tbody tr').each(function(){
        const absences = parseInt($(this).find('td:eq(15)').text())||0;
        $(this).removeClass('row-green row-yellow row-red');
        if(absences<3) $(this).addClass('row-green').find('td:eq(17)').text('Excellent Attendance');
    });
}

function resetColors(){
    $('#table tbody tr').each(function(){
        $(this).removeClass('row-green row-yellow row-red');
        $(this).find('td:eq(17)').text('');
    });
}

function showReport(){
    let totalStudents=0,totalPresence=0,totalParticipation=0;
    $('#table tbody tr').each(function(){
        totalStudents++;
        const presence = 6 - parseInt($(this).find('td:eq(15)').text()||0);
        const part = parseInt($(this).find('td:eq(16)').text()||0);
        totalPresence += presence;
        totalParticipation += part;
    });
    $('#reportSection').show();
    $('#reportSummary').html(`<p>Total Students: ${totalStudents}</p>
                              <p>Total Presence: ${totalPresence}</p>
                              <p>Total Participation: ${totalParticipation}</p>`);
    const ctx = document.getElementById('attendanceChart').getContext('2d');
    if(chartInstance) chartInstance.destroy();
    chartInstance = new Chart(ctx,{
        type:'bar',
        data:{
            labels:['Students','Presence','Participation'],
            datasets:[{label:'Attendance Summary',data:[totalStudents,totalPresence,totalParticipation],backgroundColor:['#b74264','#6c5ce7','#fd79a8']}]
        },
        options:{responsive:true, scales:{y:{beginAtZero:true}}}
    });
}

$('#addStudentForm').submit(function(e){
    e.preventDefault();
    const data = { fullname: $('#fullname').val().trim(), matricule: $('#matricule').val().trim(), group_id: $('#group_id').val().trim() };
    if(!data.fullname || !data.matricule || !data.group_id) return alert('All fields are required!');
    $.post('add_student.php', data, function(){ $('#addSuccess').show().delay(2000).fadeOut(); loadStudents(); $('#addStudentForm')[0].reset(); });
});

$(document).ready(function(){ loadStudents(); });
</script>
</body>
</html>
