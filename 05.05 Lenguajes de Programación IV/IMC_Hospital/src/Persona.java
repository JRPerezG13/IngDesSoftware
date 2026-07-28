
import javax.swing.JOptionPane;

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Classes/Class.java to edit this template
 */

/**
 *
 * @author PERGA
 */

public class Persona {
    private float peso;
    private float estatura;
    private float imc;

    public float getPeso() {
        return peso;
    }

    public void setPeso(float peso) {
        this.peso = peso;
    }

    public float getEstatura() {
        return estatura;
    }

    public void setEstatura(float estatura) {
        this.estatura = estatura;
    }


    public float getImc() {
        if (estatura > 0) {
            imc = peso / (estatura * estatura);
        } else {
            imc = 0;
        }
        return imc;
    }
    
    public String getCategoria(){
        float resultado = getImc();
        if(resultado < 18.5){
            return "Bajo peso";
        } else if(resultado <= 24.9){
            return "Normal";
        } else if(resultado <= 29.9){
            return "Sobrepeso";
        } else if(resultado <= 34.9){
            return "Obesidad I";
        } else if(resultado <= 39.9){
            return "Obesidad II";
        } else {
            return "Obesidad III";
        }
    }
}