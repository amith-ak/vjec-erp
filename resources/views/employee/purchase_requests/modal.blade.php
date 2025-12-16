<!-- Purchase Request Modal -->
<div class="modal fade" id="purchaseRequestModal" tabindex="-1" aria-labelledby="purchaseRequestModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form action="{{ route('purchase-requests.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="purchaseRequestModalLabel">New Purchase Request</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          {{-- Request Type (Auto-filled) --}}
          <div class="mb-3">
            <label for="modal_request_type">Request Type</label>
            <input type="text" id="modal_request_type" class="form-control" readonly>
            <input type="hidden" id="hidden_request_type" name="request_type_id">
          </div>

          {{-- Category (Auto-filled) --}}
          <div class="mb-3">
            <label for="modal_category">Category</label>
            <input type="text" id="modal_category" class="form-control" readonly>
            <input type="hidden" id="hidden_category" name="category_id">
          </div>

          {{-- Subcategory (Auto-filled) --}}
          <div class="mb-3">
            <label for="modal_subcategory">Subcategory</label>
            <input type="text" id="modal_subcategory" class="form-control" readonly>
            <input type="hidden" id="hidden_subcategory" name="sub_category_id">
          </div>

          {{-- Item Name --}}
          <div class="mb-3">
            <label for="modal_item_name">Item Name</label>
            <input type="text" class="form-control" id="modal_item_name" name="item_name" required>
          </div>

          {{-- Quantity --}}
          <div class="mb-3">
            <label for="modal_quantity">Quantity</label>
            <input type="number" class="form-control" id="modal_quantity" name="quantity" min="1" required>
          </div>

          {{-- Budget Copy (File Upload) --}}
          <div class="mb-3">
            <label for="modal_budget_copy">Budget Copy</label>
            <input type="file" class="form-control" id="modal_budget_copy" name="budget_copy" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" required>
          </div>

          {{-- Justification Notes (File Upload) --}}
          <div class="mb-3">
            <label for="modal_justification_file">Justification Notes</label>
            <input type="file" class="form-control" id="modal_justification_file" name="justification_file" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" required>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Submit Purchase Request</button>
        </div>
      </form>
    </div>
  </div>
</div>
