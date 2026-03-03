import tkinter as tk

def hora_real(tiempo):
    try:
        h, m = map(int, tiempo.split(":"))
        if m == 0:
            h = 12 - h
            m = 0
        else:
            h = 11 - h
            m = 60 - m
        if h < 0:
            h += 12
        if h == 12:
            h = 0
        return f"{h:02d}:{m:02d}"
    except:
        return "Formato inválido"

def calcular():
    entrada = campo.get()
    resultado = hora_real(entrada)
    salida.config(text="Hora real: " + resultado)

# ====== INTERFAZ ======
ventana = tk.Tk()
ventana.title("🪞 Reloj en el Espejo")
ventana.geometry("300x150")
ventana.configure(bg="black")

tk.Label(ventana, text="Hora en el espejo (HH:MM):", fg="yellow", bg="black", font=("Arial", 12)).pack(pady=5)
campo = tk.Entry(ventana, font=("Arial", 14), justify="center")
campo.pack()

tk.Button(ventana, text="Calcular", command=calcular, bg="green", fg="white", font=("Arial", 12)).pack(pady=10)
salida = tk.Label(ventana, text="", fg="cyan", bg="black", font=("Arial", 14, "bold"))
salida.pack()

ventana.mainloop()