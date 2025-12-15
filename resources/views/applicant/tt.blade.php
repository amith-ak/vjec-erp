<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Declaration Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<div class="container mt-5">
    <div class="form-check">
        <input type="checkbox" class="form-check-input" id="declarationCheck">
        <label class="form-check-label" for="declarationCheck">
            I agree to the <a href="#" data-bs-toggle="modal" data-bs-target="#declarationModal">Declaration</a>
        </label>
    </div>
</div>

<!-- Modal for Declaration -->
<div class="modal fade" id="declarationModal" tabindex="-1" aria-labelledby="declarationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="declarationModalLabel">Declaration</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>
                    I hereby declare that the information provided in this application is true and correct to the best of my knowledge. 
                    I understand that any false information may lead to the rejection of my application or cancellation of my admission.
                </p>
                <p>
                    I also agree to abide by the rules and regulations of the institution and maintain the discipline required.
                </p>

                <div class="row mt-4">
                    <!-- Left Side: Candidate's Details -->
                    <div class="col-md-6">
                        <label>Place:</label>
                        <input type="text" class="form-control mb-2" placeholder="Enter Place">

                        <label>Date:</label>
                        <input type="date" class="form-control mb-3">

                        <div class="text-center mt-3">
                            <label><strong>Candidate's Signature</strong></label>
                            <div class="border p-4 mt-2" style="height: 80px;">
                                <!-- Signature area -->
                            </div>
                        </div>
                    </div>

                    <!-- Right Side: Parent's Signature -->
                    <div class="col-md-6">
                        <div class="text-center">
                            <label><strong>Parent's Signature</strong></label>
                            <div class="border p-4 mt-4" style="height: 80px;">
                                <!-- Signature area -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Agree & Submit</button>
            </div>
        </div>
    </div>
</div>

</body>
</html>
