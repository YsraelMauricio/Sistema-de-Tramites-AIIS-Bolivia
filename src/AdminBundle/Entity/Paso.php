<?php

namespace AdminBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Paso
 *
 * @ORM\Entity(repositoryClass="AdminBundle\Repository\PasoRepository")
 * @ORM\Table(name="paso", indexes={@ORM\Index(name="idtramite", columns={"id_tramite"})})
 * @ORM\Entity
 */
class Paso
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
     * @var integer
     *
     * @ORM\Column(name="prioridad", type="integer", nullable=false)
     */
    private $prioridad = '1';

    /**
     * @var string
     *
     * @ORM\Column(name="nombre", type="string", length=255, nullable=false)
     */
    private $nombre;

    /**
     * @var string
     *
     * @ORM\Column(name="plazo", type="string", length=20, nullable=false)
     */
    private $plazo;

    /**
     * @var \AdminBundle\Entity\Tramite
     *
     * @ORM\ManyToOne(targetEntity="AdminBundle\Entity\Tramite")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tramite", referencedColumnName="id")
     * })
     */
    private $idTramite;


    private $idArea;


    private $requisito;

    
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
     * Set prioridad
     *
     * @param integer $prioridad
     *
     * @return Paso
     */
    public function setPrioridad($prioridad)
    {
        $this->prioridad = $prioridad;

        return $this;
    }

    /**
     * Get prioridad
     *
     * @return integer
     */
    public function getPrioridad()
    {
        return $this->prioridad;
    }

    /**
     * Set nombre
     *
     * @param string $nombre
     *
     * @return Paso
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
     * Set plazo
     *
     * @param string $plazo
     *
     * @return Paso
     */
    public function setPlazo($plazo)
    {
        $this->plazo = $plazo;

        return $this;
    }

    /**
     * Get plazo
     *
     * @return string
     */
    public function getPlazo()
    {
        return $this->plazo;
    }

    /**
     * Set idTramite
     *
     * @param \AdminBundle\Entity\Tramite $idTramite
     *
     * @return Paso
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

    /**
     * Set idArea
     *
     * @param \AdminBundle\Entity\Area $idArea
     *
     * @return Paso
     */
    public function setIdArea(\AdminBundle\Entity\Area $idArea = null)
    {
        $this->idArea = $idArea;

        return $this;
    }

    /**
     * Get idArea
     *
     * @return \AdminBundle\Entity\Area
     */
    public function getIdArea()
    {
        return $this->idArea;
    }

    /**
     * Set requisito
     *
     * @param string $requisito
     *
     * @return Paso
     */
    public function setRequisito($requisito)
    {
        $this->requisito = $requisito;

        return $this;
    }

    /**
     * Get requisito
     *
     * @return string
     */
    public function getRequisito()
    {
        return $this->requisito;
    }
}
