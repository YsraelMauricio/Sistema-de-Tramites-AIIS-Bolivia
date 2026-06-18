<?php

namespace AdminBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Seguimiento
 *
 * @ORM\Table(name="seguimiento", indexes={@ORM\Index(name="idpaso", columns={"id_paso"}), @ORM\Index(name="idtramite", columns={"id_tramite"}), @ORM\Index(name="idusuario", columns={"id_usuario"})})
 * @ORM\Entity(repositoryClass="AdminBundle\Repository\SeguimientoRepository")
 */
class Seguimiento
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
     * @var \Date
     *
     * @ORM\Column(name="fecha", type="date", nullable=true)
     */
    private $fecha;

    /**
     * @var string
     *
     * @ORM\Column(name="estado", type="string", length=50, nullable=true)
     */
    private $estado = '\'PENDIENTE\'';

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
     * @var \AdminBundle\Entity\Paso
     *
     * @ORM\ManyToOne(targetEntity="AdminBundle\Entity\Paso")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_paso", referencedColumnName="id")
     * })
     */
    private $idPaso;

    /**
     * @var \AdminBundle\Entity\Usuario
     *
     * @ORM\ManyToOne(targetEntity="AdminBundle\Entity\Usuario")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_usuario", referencedColumnName="id")
     * })
     */
    private $idUsuario;

    /**
     * @var \AdminBundle\Entity\Solicitud
     *
     * @ORM\ManyToOne(targetEntity="AdminBundle\Entity\Solicitud")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_solicitud", referencedColumnName="id")
     * })
     */
    private $idSolicitud;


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
     * @param \Date $fecha
     *
     * @return Seguimiento
     */
    public function setFecha($fecha)
    {
        $this->fecha = $fecha;

        return $this;
    }

    /**
     * Get fecha
     *
     * @return \Date
     */
    public function getFecha()
    {
        return $this->fecha;
    }

    /**
     * Set estado
     *
     * @param string $estado
     *
     * @return Seguimiento
     */
    public function setEstado($estado)
    {
        $this->estado = $estado;

        return $this;
    }

    /**
     * Get estado
     *
     * @return string
     */
    public function getEstado()
    {
        return $this->estado;
    }

    /**
     * Set idTramite
     *
     * @param \AdminBundle\Entity\Tramite $idTramite
     *
     * @return Seguimiento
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
     * Set idPaso
     *
     * @param \AdminBundle\Entity\Paso $idPaso
     *
     * @return Seguimiento
     */
    public function setIdPaso(\AdminBundle\Entity\Paso $idPaso = null)
    {
        $this->idPaso = $idPaso;

        return $this;
    }

    /**
     * Get idPaso
     *
     * @return \AdminBundle\Entity\Paso
     */
    public function getIdPaso()
    {
        return $this->idPaso;
    }

    /**
     * Set idUsuario
     *
     * @param \AdminBundle\Entity\Usuario $idUsuario
     *
     * @return Seguimiento
     */
    public function setIdUsuario(\AdminBundle\Entity\Usuario $idUsuario = null)
    {
        $this->idUsuario = $idUsuario;

        return $this;
    }

    /**
     * Get idUsuario
     *
     * @return \AdminBundle\Entity\Usuario
     */
    public function getIdUsuario()
    {
        return $this->idUsuario;
    }


    /**
     * Set idSolicitud
     *
     * @param \AdminBundle\Entity\Solicitud $idSolicitud
     *
     * @return Seguimiento
     */
    public function setIdSolicitud(\AdminBundle\Entity\Solicitud $idSolicitud = null)
    {
        $this->idSolicitud = $idSolicitud;

        return $this;
    }

    /**
     * Get idSolicitud
     *
     * @return \AdminBundle\Entity\Solicitud
     */
    public function getIdSolicitud()
    {
        return $this->idSolicitud;
    }
}
