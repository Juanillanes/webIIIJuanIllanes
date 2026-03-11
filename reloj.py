hora = input("Ingrese la hora vista en el espejo (HH:MM): ")

h, m = map(int, hora.split(":"))

# convertir a minutos
min_espejo = (h % 12) * 60 + m

# calcular hora real
min_real = (720 - min_espejo) % 720

real_h = min_real // 60
real_m = min_real % 60

if real_h == 0:
    real_h = 12

print("Hora real:", f"{real_h:02d}:{real_m:02d}")