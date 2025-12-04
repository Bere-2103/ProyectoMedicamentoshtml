let medicamentos = [
    { nombre: "Paracetamol", dosis: "1 cápsula", frecuencia: "Cada 4 horas", proxima: "16:00" }
];

let editIndex = null;

function renderCards() {
    const container = document.getElementById('medList');
    if (!container) return;

    container.innerHTML = "";
    medicamentos.forEach((med, index) => {
        container.innerHTML += `
            <div class="card">
                <div class="card-info">
                    <strong>${med.nombre}</strong><br>
                    ${med.frecuencia}<br>
                    Dosis: ${med.dosis} | Próx: ${med.proxima}
                </div>
                <div class="card-buttons">
                    <button class="edit" onclick="openEdit(${index})">✏️</button>
                    <button class="delete" onclick="deleteMed(${index})">❌</button>
                </div>
            </div>
        `;
    });
}

function deleteMed(index) {
    medicamentos.splice(index, 1);
    renderCards();
}

function openEdit(index) {
    editIndex = index;
    document.getElementById('editName').value = medicamentos[index].nombre;
    document.getElementById('editDose').value = medicamentos[index].dosis;
    document.getElementById('editModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('editModal').style.display = 'none';
}

function saveEdit() {
    medicamentos[editIndex].nombre = document.getElementById('editName').value;
    medicamentos[editIndex].dosis = document.getElementById('editDose').value;
    closeModal();
    renderCards();
}

/* SI EXISTE LISTA, RENDERIZAR */
document.addEventListener("DOMContentLoaded", renderCards);
