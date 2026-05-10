import Swal from "sweetalert2";

export async function confirmDelete({
  title = "Tem certeza?",
  text = "Esta ação não poderá ser desfeita.",
  confirmText = "Sim, remover",
  cancelText = "Cancelar",
}) {
  const result = await Swal.fire({
    icon: "warning",
    title,
    text,
    showCancelButton: true,
    confirmButtonText: confirmText,
    cancelButtonText: cancelText,
    confirmButtonColor: "#d33",
    cancelButtonColor: "#6b7280",
    reverseButtons: true,
  });

  return result.isConfirmed;
}