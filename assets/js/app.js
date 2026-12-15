const output = document.getElementById("jsonOutput");
const statusText = document.getElementById("requestStatus");

const demoResponse = {
  success: true,
  mode: "simulation",
  message: "Réponse de démonstration uniquement.",
  data: {
    reference: "DEMO-0001",
    person: {
      name: "Alex Exemple",
      date_of_birth: "2000-01-01",
      place_of_birth: "Ville fictive"
    },
    note: "Toutes les valeurs sont inventées. Aucun registre officiel n'a été consulté."
  }
};

document.getElementById("runDemo").addEventListener("click", () => {
  output.textContent = JSON.stringify(demoResponse, null, 2);
  statusText.textContent = "✓ Réponse simulée générée localement.";
});

document.getElementById("copyJson").addEventListener("click", async () => {
  try {
    await navigator.clipboard.writeText(output.textContent);
    statusText.textContent = "✓ JSON copié.";
  } catch {
    statusText.textContent = "Copie indisponible dans ce navigateur.";
  }
});

document.getElementById("copyEndpoint").addEventListener("click", async () => {
  try {
    await navigator.clipboard.writeText(document.getElementById("endpoint").textContent);
    statusText.textContent = "✓ Chemin copié.";
  } catch {
    statusText.textContent = "Copie indisponible dans ce navigateur.";
  }
});
