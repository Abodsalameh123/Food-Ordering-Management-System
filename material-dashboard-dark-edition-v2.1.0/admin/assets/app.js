const addSnackModal = new bootstrap.Modal(
  document.getElementById("addSnackModal"),
);

$("#addRecordBtn").on("click", function () {
  $("#addSnackForm")[0].reset();
  addSnackModal.show();
});
const modalElement = document.getElementById("editOrderModal");

const modalInstance = bootstrap.Modal.getInstance(modalElement);

if (modalInstance) {
  modalInstance.hide();
}
