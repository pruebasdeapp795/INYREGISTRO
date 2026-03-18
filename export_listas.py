import pandas as pd
import json
import os

def export_listas():
    # Load sheet
    df = pd.read_excel('librodeejjj.xlsm', sheet_name='LISTAS')
    
    # Process Supervisors
    # Extract columns 'SUPERVISORES' and 'SUPERVISORES.1'
    supervisores = df[['SUPERVISORES', 'SUPERVISORES.1']].dropna(how='all')
    supervisores_list = []
    for _, row in supervisores.iterrows():
        if pd.notna(row['SUPERVISORES']) or pd.notna(row['SUPERVISORES.1']):
            supervisores_list.append({
                'alias': str(row['SUPERVISORES']) if pd.notna(row['SUPERVISORES']) else None,
                'name': str(row['SUPERVISORES.1']) if pd.notna(row['SUPERVISORES.1']) else None
            })
            
    # Other lists
    column_maps = {
        'MATERIALES': 'materiales',
        'DIAS': 'dias',
        'TURNO': 'turno',
        'INYECTORAS': 'inyectoras',
        'ESTATUS': 'estatus',
        'CATEGORIA DE CAUSAL': 'categoria_causal'
    }
    
    listas_data = []
    # Find max length
    max_len = 0
    for col in column_maps.keys():
        if col in df.columns:
            max_len = max(max_len, len(df[col]))
            
    for i in range(max_len):
        row_data = {}
        has_data = False
        for excel_col, db_col in column_maps.items():
            if excel_col in df.columns and i < len(df[excel_col]):
                val = df[excel_col].iloc[i]
                if pd.notna(val):
                    # Handle date for DIAS
                    if excel_col == 'DIAS':
                        row_data[db_col] = str(val.date()) if hasattr(val, 'date') else str(val)
                    else:
                        row_data[db_col] = str(val)
                    has_data = True
                else:
                    row_data[db_col] = None
            else:
                row_data[db_col] = None
        
        if has_data:
            listas_data.append(row_data)

    # Save to JSON
    with open('storage/app/imports/supervisores.json', 'w', encoding='utf-8') as f:
        json.dump(supervisores_list, f, ensure_ascii=False, indent=4)
        
    with open('storage/app/imports/listas.json', 'w', encoding='utf-8') as f:
        json.dump(listas_data, f, ensure_ascii=False, indent=4)

if __name__ == '__main__':
    export_listas()
