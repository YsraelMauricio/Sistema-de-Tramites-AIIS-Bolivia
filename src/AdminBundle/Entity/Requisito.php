<?php

namespace AdminBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Requisito
 *
 * @ORM\Table(name="requisito", indexes={@ORM\Index(name="id_tramite", columns={"id_tramite"})})
 * @ORM\Entity
 */
class Requisito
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
     * @var string
     *
     * @ORM\Column(name="detalle", type="string", length=255, nullable=false)
     */
    private $detalle;

    /**
     * @var integer
     *
     * @ORM\Column(name="cantidad", type="integer", nullable=false)
     */
    private $cantidad;

    /**
     * @var string
     *
     * @ORM\Column(name="tipo", type="string", length=255, nullable=false)
     */
    private $tipo = '\'\'\'\'';

    /**
     * @var string
     *
     * @ORM\Column(name="observaciones", type="string", length=255, nullable=false)
     */
    private $observaciones = '\'\'\'\'';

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
     * Set detalle
     *
     * @param string $detalle
     *
     * @return Requisito
     */
    public function setDetalle($detalle)
    {
        $this->detalle = $detalle;

        return $this;
    }

    /**
     * Get detalle
     *
     * @return string
     */
    public function getDetalle()
    {
        return $this->detalle;
    }

    /**
     * Set cantidad
     *
     * @param integer $cantidad
     *
     * @return Requisito
     */
    public function setCantidad($cantidad)
    {
        $this->cantidad = $cantidad;

        return $this;
    }

    /**
     * Get cantidad
     *
     * @return integer
     */
    public function getCantidad()
    {
        return $this->cantidad;
    }

    /**
     * Set tipo
     *
     * @param string $tipo
     *
     * @return Requisito
     */
    public function setTipo($tipo)
    {
        $this->tipo = $tipo;

        return $this;
    }

    /**
     * Get tipo
     *
     * @return string
     */
    public function getTipo()
    {
        return $this->tipo;
    }

    /**
     * Set observaciones
     *
     * @param string $observaciones
     *
     * @return Requisito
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
     * Set idTramite
     *
     * @param \AdminBundle\Entity\Tramite $idTramite
     *
     * @return Requisito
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
