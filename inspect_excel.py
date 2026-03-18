import openpyxl

wb = openpyxl.load_workbook('librodeejjj.xlsm', data_only=False)
ws = wb['FORMULARIO']

print("--- Extended Form Map ---")
for r in range(15, 40):
    row_data = []
    for c in range(3, 13): # C to L
        cell = ws.cell(row=r, column=c)
        val = cell.value
        addr = cell.coordinate
        if val:
            row_data.append(f"[{addr}]{val}")
    if row_data:
        print(f"Row {r}: {' | '.join(row_data)}")
