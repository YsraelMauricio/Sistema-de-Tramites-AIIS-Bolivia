<?php

namespace AdminBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Solicitud
 *
 * @ORM\Table(name="solicitud", indexes={@ORM\Index(name="fk_tramite", columns={"id_tramite"}), @ORM\Index(name="cliente", columns={"cliente"})})
 * @ORM\Entity
 */
class Solicitud
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="integer")
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $id;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha", type="date", nullable=true)
     */
    private $fecha;

    /**
     * @var string
     *
     * @ORM\Column(name="descripcion", type="text", length=65535, nullable=true)
     */
    private $descripcion;

    /**
     * @var string
     *
     * @ORM\Column(name="observacion", type="text", length=65535, nullable=true)
     */
    private $observacion;

    /**
     * @var \AdminBundle\Entity\Usuario
     *
     * @ORM\ManyToOne(targetEntity="AdminBundle\Entity\Usuario")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="cliente", referencedColumnName="id")
     * })
     */
    private $cliente;

    /**
     * @var \AdminBundle\Entity\Tramite
     *
     * @ORM\ManyToOne(targetEntity="AdminBundle\Entity\Tramite")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tramite", referencedColumnName="id")
     * })
     */
    private $idTramite;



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
     * Set fecha
     *
     * @param \DateTime $fecha
     *
     * @return Solicitud
     */
    public function setFecha($fecha)
    {
        $this->fecha = $fecha;

        return $this;
    }

    /**
     * Get fecha
     *
     * @return Date
     */
    public function getFecha()
    {
        return $this->fecha;
    }

    /**
     * Set descripcion
     *
     * @param string $descripcion
     *
     * @return Solicitud
     */
    public function setDescripcion($descripcion)
    {
        $this->descripcion = $descripcion;

        return $this;
    }

    /**
     * Get descripcion
     *
     * @return string
     */
    public function getDescripcion()
    {
        return $this->descripcion;
    }

    /**
     * Set observacion
     *
     * @param string $observacion
     *
     * @return Solicitud
     */
    public function setObservacion($observacion)
    {
        $this->observacion = $observacion;

        return $this;
    }

    /**
     * Get observacion
     *
     * @return string
     */
    public function getObservacion()
    {
        return $this->observacion;
    }

    /**
     * Set cliente
     *
     * @param \AdminBundle\Entity\Usuario $cliente
     *
     * @return Solicitud
     */
    public function setCliente(\AdminBundle\Entity\Usuario $cliente = null)
    {
        $this->cliente = $cliente;

        return $this;
    }

    /**
     * Get cliente
     *
     * @return \AdminBundle\Entity\Usuario
     */
    public function getCliente()
    {
        return $this->cliente;
    }

    /**
     * Set idTramite
     *
     * @param \AdminBundle\Entity\Tramite $idTramite
     *
     * @return Solicitud
     */
    public function setIdTramite(\AdminBundle\Entity\Tramite $idTramite = null)
    {
        $this->idTramite = $idTramite;

        return $this;
    }

    /**
     * Get idTramite
     *
     * @return \AdminBundle\Entity\Tramite
     */
    public function getIdTramite()
    {
        return $this->idTramite;
    }
}
