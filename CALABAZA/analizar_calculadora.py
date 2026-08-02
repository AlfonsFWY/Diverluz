from pathlib import Path

try:
    from openpyxl import load_workbook
except Exception as exc:
    raise SystemExit(f"No se pudo importar openpyxl: {exc}")

BASE_DIR = Path(__file__).resolve().parent
WORKBOOK = BASE_DIR / "Calculadora_Rentabilidad_DiverLuz_v1.xlsx"

if not WORKBOOK.exists():
    raise SystemExit(f"No se encontró el archivo: {WORKBOOK}")

print(f"Analizando: {WORKBOOK.name}")

try:
    wb = load_workbook(WORKBOOK, data_only=True)
    print("Hojas encontradas:")
    for sheet in wb.sheetnames:
        print(f"- {sheet}")
except Exception as exc:
    print("No se pudo cargar el libro con openpyxl.")
    print(f"Error: {exc}")
    print("Posible acción: abrir el archivo en Excel y guardarlo de nuevo en un formato más compatible.")
