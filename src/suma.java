/**
 * Clase utilitaria para operaciones matemáticas.
 * @author Roberto
 * @version 1.0
 */
public class suma {

    /**
     * Suma dos números enteros.
     * @param n1 Primer número
     * @param n2 Segundo número
     * @return El resultado
     */
    public static int sumar(int n1, int n2) {
        int resultado = n1 + n2;
        return resultado;
    }

    public static void main(String[] args) {
        int num1 = 5;
        int num2 = 3;
        System.out.println(sumar(num1, num2));
    }

}
