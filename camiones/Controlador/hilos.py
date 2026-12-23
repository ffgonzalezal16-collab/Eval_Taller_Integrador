import threading
import timeit
import random

def suma_parcial(arr, inicio, fin, resultado, index):
    resultado[index] = sum(arr[inicio:fin])




arr = [random.randint(1, 100) for _ in range(10000000)]
resultado = [0,0,0,0]
hilos = []
tam = len(arr) // 4


inicio_seq = timeit.default_timer()
suma_secuencial = sum(arr)
cierre_seq = timeit.default_timer()

tiempo_seq_ms = (cierre_seq - inicio_seq) * 1000  # Convertir a milisegundos
print(f"SecuencialResultado: {suma_secuencial} | Tiempo: {tiempo_seq_ms:.2f} ms")
# Crear cuatro hilos para realizar la suma en paralelo
hilos.append(threading.Thread(target=suma_parcial, args=(arr, 0, tam, resultado, 0)))
hilos.append(threading.Thread(target=suma_parcial, args=(arr, tam, 2 *tam, resultado, 1)))
hilos.append(threading.Thread(target=suma_parcial, args=(arr, 2 * tam, 3 *tam, resultado, 2)))
hilos.append(threading.Thread(target=suma_parcial, args=(arr, 3 * tam, len(arr), resultado, 3)))

# Iniciar hilos
inicio = timeit.default_timer()
for hilo in hilos:
    hilo.start()

# Esperar a que los hilos terminen
for hilo in hilos:
    hilo.join()
cierre = timeit.default_timer()
print(f"Tiempo de ejecución: {cierre - inicio:.6f} segundos")

# Combinar resultados parciales
suma_total = sum(resultado)
print(suma_total)  # Resultado: 55