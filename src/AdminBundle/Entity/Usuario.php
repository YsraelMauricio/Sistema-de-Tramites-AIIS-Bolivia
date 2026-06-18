<?php

namespace AdminBundle\Entity;

use Symfony\Component\Security\Core\User\UserInterface;
// obligatorio colocar es para la validación de los formularios por anotacioón
use Symfony\Component\Validator\Constraints as Assert;
// sirve para que no se repitan los valores y sean unicos
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

//aplica para el Repository
use Doctrine\ORM\Mapping\Entity;

/**
 * Usuario
 * @UniqueEntity("ci")
 * @UniqueEntity("email")
 * @UniqueEntity("usuario")
 * @Entity(repositoryClass="AdminBundle\Repository\TusuarioRepository")
 */
class Usuario implements UserInterface
{
    /**
     * @var integer
     */
    private $id;

    /**
     * @var string
     * @Assert\NotBlank(message = "No puede estar en blanco")
     */
    private $role;
    

    /**
     * @var string
     */
    private $gradoAcademico;

    /**
     * @var string
     */
    private $grupoSanguineo;


    /**
     * @var string
     * @Assert\NotBlank(
     *      message = "No puede estar en blanco",
     *)
     * @Assert\Length(
     *      min = 4,
     *      max = 40,
     *      minMessage = "El Nombre del Campo debe tener mínimo {{ limit }} caracteres de longitud.",
     *      maxMessage = "El Nombre debe tener maximo {{ limit }} caracteres de longitud."
     * )
     */
    private $usuario;

    /**
     * @var string
     * @Assert\Length(
     *      min = 3,
     *      max = 50,
     *      minMessage = "La contraseña debe tener mínimo {{ limit }} caracteres de longitud.",
     *      maxMessage = "La contraseña debe tener maximo {{ limit }} caracteres de longitud."
     * )
     */
    private $password;

    // autenticacion
    public function getUsername() {
      return $this->usuario;
    }

    public function getSalt() {
      return null;
    }

    public function getRoles() {
      return array($this->getRole());
    }

    public function eraseCredentials(){

    }

    /** @see \Serializable::serialize() */
    public function serialize()
    {
        return serialize([
            $this->id,
            $this->usuario,
            $this->password,
            // see section on salt below
            // $this->salt,
        ]);
    }    

    /** @see \Serializable::unserialize() */
    public function unserialize($serialized)
    {
        list (
            $this->id,
            $this->username,
            $this->password,
            // see section on salt below
            // $this->salt
        ) = unserialize($serialized, ['allowed_classes' => false]);
    }    

    // fin de autenticacion

    /**
     * Get id
     *
     * @return integer
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set role
     *
     * @param string $role
     *
     * @return Usuario
     */
    public function setRole($role)
    {
        $this->role = $role;

        return $this;
    }

    /**
     * Get role
     *
     * @return string
     */
    public function getRole()
    {
        return $this->role;
    }

    /**
     * Set gradoAcademico
     *
     * @param string $gradoAcademico
     *
     * @return Usuario
     */
    public function setGradoAcademico($gradoAcademico)
    {
        $this->gradoAcademico = $gradoAcademico;

        return $this;
    }

    /**
     * Get gradoAcademico
     *
     * @return string
     */
    public function getGradoAcademico()
    {
        return $this->gradoAcademico;
    }

    /**
     * Set usuario
     *
     * @param string $usuario
     *
     * @return Usuario
     */
    public function setUsuario($usuario)
    {
        $this->usuario = $usuario;

        return $this;
    }

    /**
     * Get usuario
     *
     * @return string
     */
    public function getUsuario()
    {
        return $this->usuario;
    }

    /**
     * Set password
     *
     * @param string $password
     *
     * @return Usuario
     */
    public function setPassword($password)
    {
        $this->password = $password;

        return $this;
    }

    /**
     * Get password
     *
     * @return string
     */
    public function getPassword()
    {
        return $this->password;
    }
    
    /**
     * @var string
     * @Assert\NotBlank(
     *      message = "No puede estar en blanco",
     *)
     * @Assert\Regex(
     *     pattern="/\d/",
     *     match=false,
     *     message="La ciudad no puede tener números."
     * )
     * @Assert\Length(
     *      min = 2,
     *      max = 40,
     *      minMessage = "El Nombre del Campo debe tener mínimo {{ limit }} caracteres de longitud.",
     *      maxMessage = "El Nombre debe tener maximo {{ limit }} caracteres de longitud."
     * )
     */
    private $nombre;

    /**
     * @var string
     * @Assert\Regex(
     *     pattern="/\d/",
     *     match=false,
     *     message="La ciudad no puede tener números."
     * )
     * @Assert\Length(
     *      min = 2,
     *      max = 40,
     *      minMessage = "El Nombre del Campo debe tener mínimo {{ limit }} caracteres de longitud.",
     *      maxMessage = "El Nombre debe tener maximo {{ limit }} caracteres de longitud."
     * )
     */
    private $paterno;

    /**
     * @var string
     * @Assert\Regex(
     *     pattern="/\d/",
     *     match=false,
     *     message="La ciudad no puede tener números."
     * )
     * @Assert\Length(
     *      min = 2,
     *      max = 40,
     *      minMessage = "El Nombre del Campo debe tener mínimo {{ limit }} caracteres de longitud.",
     *      maxMessage = "El Nombre debe tener maximo {{ limit }} caracteres de longitud."
     * )
     */
    private $materno;

    /**
     * @var string
     * @Assert\NotBlank(
     *      message = "No puede estar en blanco",
     *)
     * @Assert\Length(
     *      min = 6,
     *      max = 11,
     *      minMessage = "El Nombre del Campo debe tener mínimo {{ limit }} caracteres de longitud.",
     *      maxMessage = "El Nombre debe tener maximo {{ limit }} caracteres de longitud."
     * )
     */
    private $ci;

    /**
     * @var string
     * @Assert\Length(
     *      min = 4,
     *      max = 60,
     *      minMessage = "El Nombre del Campo debe tener mínimo {{ limit }} caracteres de longitud.",
     *      maxMessage = "El Nombre debe tener maximo {{ limit }} caracteres de longitud."
     * )
     */
    private $direccion;

    /**
     * @var string
     * @Assert\Length(
     *      min = 4,
     *      max = 255,
     *      minMessage = "El Nombre del Campo debe tener mínimo {{ limit }} caracteres de longitud.",
     *      maxMessage = "El Nombre debe tener maximo {{ limit }} caracteres de longitud."
     * )
     */
    private $observaciones;

    /**
     * @var \AdminBundle\Entity\TipoDepartamento
     */
    private $idCiDepartamento;




    /**
     * Set nombre
     *
     * @param string $nombre
     *
     * @return Usuario
     */
    public function setNombre($nombre)
    {
        $this->nombre = $nombre;

        return $this;
    }

    /**
     * Get nombre
     *
     * @return string
     */
    public function getNombre()
    {
        return $this->nombre;
    }

    /**
     * Set paterno
     *
     * @param string $paterno
     *
     * @return Usuario
     */
    public function setPaterno($paterno)
    {
        $this->paterno = $paterno;

        return $this;
    }

    /**
     * Get paterno
     *
     * @return string
     */
    public function getPaterno()
    {
        return $this->paterno;
    }

    /**
     * Set materno
     *
     * @param string $materno
     *
     * @return Usuario
     */
    public function setMaterno($materno)
    {
        $this->materno = $materno;

        return $this;
    }

    /**
     * Get materno
     *
     * @return string
     */
    public function getMaterno()
    {
        return $this->materno;
    }

    /**
     * Set ci
     *
     * @param string $ci
     *
     * @return Usuario
     */
    public function setCi($ci)
    {
        $this->ci = $ci;

        return $this;
    }

    /**
     * Get ci
     *
     * @return string
     */
    public function getCi()
    {
        return $this->ci;
    }

    /**
     * Set direccion
     *
     * @param string $direccion
     *
     * @return Usuario
     */
    public function setDireccion($direccion)
    {
        $this->direccion = $direccion;

        return $this;
    }

    /**
     * Get direccion
     *
     * @return string
     */
    public function getDireccion()
    {
        return $this->direccion;
    }

    /**
     * Set observaciones
     *
     * @param string $observaciones
     *
     * @return Usuario
     */
    public function setObservaciones($observaciones)
    {
        $this->observaciones = $observaciones;

        return $this;
    }

    /**
     * Get observaciones
     *
     * @return string
     */
    public function getObservaciones()
    {
        return $this->observaciones;
    }

    /**
     * Set idCiDepartamento
     *
     * @param \AdminBundle\Entity\Departamento $idCiDepartamento
     *
     * @return Usuario
     */
    public function setIdCiDepartamento(\AdminBundle\Entity\Departamento $idCiDepartamento = null)
    {
        $this->idCiDepartamento = $idCiDepartamento;

        return $this;
    }

    /**
     * Get idCiDepartamento
     *
     * @return \AdminBundle\Entity\Departamento
     */
    public function getIdCiDepartamento()
    {
        return $this->idCiDepartamento;
    }
    /**
     * @var string
     * @Assert\NotBlank(
     *      message = "No puede estar en blanco",
     *)
     * @Assert\Email(
     *     message = "Este valor '{{ value }}' no es un correo válido",
     *     checkMX = true
     * )
     * @Assert\Length(
     *      min = 4,
     *      max = 50,
     *      minMessage = "El Nombre del Campo debe tener mínimo {{ limit }} caracteres de longitud.",
     *      maxMessage = "El Nombre debe tener maximo {{ limit }} caracteres de longitud."
     * )
     */
    private $email;

    /**
     * @var string
     * @Assert\NotBlank(message = "No puede estar en blanco")
     * @Assert\Length(
     *      min = 6,
     *      max = 25,
     *      minMessage = "El Nombre del Campo debe tener mínimo {{ limit }} caracteres de longitud.",
     *      maxMessage = "El Nombre debe tener maximo {{ limit }} caracteres de longitud."
     * )
     */
    private $telefono;


    /**
     * Set email
     *
     * @param string $email
     *
     * @return Usuario
     */
    public function setEmail($email)
    {
        $this->email = $email;

        return $this;
    }

    /**
     * Get email
     *
     * @return string
     */
    public function getEmail()
    {
        return $this->email;
    }

    /**
     * Set telefono
     *
     * @param string $telefono
     *
     * @return Usuario
     */
    public function setTelefono($telefono)
    {
        $this->telefono = $telefono;

        return $this;
    }

    /**
     * Get telefono
     *
     * @return string
     */
    public function getTelefono()
    {
        return $this->telefono;
    }
    // nos permite mostrar el campo nombre usuario como string, envez de id, SOLUCIÓN DE ERROR
    public function __toString(){
      return $this->getNombre(). ' ' . $this->getPaterno(). ' ' . $this->getMaterno();
    }
    /**
     * @var string   
     */
    private $foto;

    /**
     * Set foto
     *
     * @param string $foto
     *
     * @return Usuario
     */
    public function setFoto($foto)
    {
        $this->foto = $foto;

        return $this;
    }

    /**
     * Get foto
     *
     * @return string
     */
    public function getFoto()
    {
        return $this->foto;
    }

    /**
     * Get grupoSanguineo
     *
     * @return string
     */
    public function getGrupoSanguineo()
    {
        return $this->grupoSanguineo;
    }

    /**
     * Set grupoSanguineo
     *
     * @param string $grupoSanguineo
     *
     * @return Usuario
     */
    public function setGrupoSanguineo($grupoSanguineo)
    {
        $this->grupoSanguineo = $grupoSanguineo;

        return $this;
    }

}
