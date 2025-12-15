<script>
 function printCertificates() {
    var applicantName = "{{ $applicant->name }}"; // Get applicant name dynamically
    var applicantId = "{{ $applicant->applicantId }}"; // Get applicant ID dynamically
    var currentYear = new Date().getFullYear(); // Get the current year

    // Define the header for the print page
    var printHeader = `
        <div style="text-align: center; margin-bottom: 20px;margin-top: 20px;">
            <h2>Admission - ${currentYear}</h2>
            <h3>Submitted Documents</h3>
            <p><strong>Applicant Name:</strong> ${applicantName}</p>
            <p><strong>Applicant ID:</strong> ${applicantId}</p>
            <hr>
        </div>
    `;

    // Get the certificate table
    var printContents = document.getElementById("certificateTable").outerHTML;
    
    // Open a new window for printing
    var printWindow = window.open('', '', 'width=800,height=600');
    printWindow.document.write('<html><head><title>Print Certificates</title>');
    printWindow.document.write('<style> body { font-family: Arial, sans-serif; } table { width: 100%; border-collapse: collapse; margin-top: 20px; } th, td { border: 1px solid black; padding: 8px; text-align: left; } th { background-color: #f2f2f2; }</style>');
    printWindow.document.write('</head><body>');
    printWindow.document.write(printHeader); // Add the header
    printWindow.document.write(printContents); // Add the table
    printWindow.document.write('</body></html>');
    
    // Close the document and trigger print
    printWindow.document.close();
    printWindow.print();
}
</script>