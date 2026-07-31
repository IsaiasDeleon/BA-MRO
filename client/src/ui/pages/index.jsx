import axios from 'axios';
import React, { useContext, useEffect, useState } from 'react';
import { Container, Row, Col, Card, Button, Badge, Modal, Table, Alert, Form } from 'react-bootstrap';
import { ShoppingCart, Heart, CreditCard, File, X, ZoomIn, Maximize2, Tag, Package, CheckCircle } from 'react-feather';
import Carousel from 'react-multi-carousel';
import 'react-multi-carousel/lib/styles.css';
import { AuthContext } from '../../auth/AuthContext';
import { useNavigate, useLocation } from 'react-router';
import { Noti } from '../components/Notificaciones';
import Footer from '../components/footer';

const HTTP = axios.create({
  baseURL: "https://badgercore.cloud/MRO/Server/Data.php"
});

const IMAGE_BASE_URL = 'https://badgercore.cloud/MRO/Server/Images/';
const PDF_BASE_URL = 'https://badgercore.cloud/MRO/Server/PDF/';
const DEFAULT_IMAGE = 'Box.jpg';
const PRODUCTOS_ACTUALIZADOS_EVENT = 'mro-productos-actualizados';

const normalizarProductos = (data) => {
  if (Array.isArray(data)) return data;

  if (typeof data === 'string') {
    const texto = data.trim();
    const intentos = [texto, texto.slice(4)];

    for (const intento of intentos) {
      try {
        const parsed = JSON.parse(intento);
        return Array.isArray(parsed) ? parsed : [];
      } catch (e) {
        // intenta siguiente formato
      }
    }
  }

  return [];
};

const filtrarProductosActivos = (productos) => {
  return normalizarProductos(productos).filter((product) => String(product?.Estatus ?? '') === '1');
};

const getImages = (img) => {
  if (!img) return [DEFAULT_IMAGE];

  const imgs = String(img)
    .split(',')
    .map((item) => item.trim())
    .filter(Boolean);

  return imgs.length ? imgs : [DEFAULT_IMAGE];
};

const getImagenUrl = (img) => {
  const cleanImg = String(img || '').trim();
  return `${IMAGE_BASE_URL}${cleanImg || DEFAULT_IMAGE}`;
};

const getEstadoText = (estado) => String(estado) === '1' ? 'Nuevo' : 'Semi-nuevo';
const getEstatusText = (estatus) => String(estatus) === '1' ? 'Disponible' : 'No disponible';

const getPriceData = (product) => {
  const normal = Number(product?.monto || 0);
  const offer = Number(product?.montoOferta || 0);
  const hasOffer = offer > 0 && offer < normal;

  return {
    normal,
    offer,
    hasOffer,
    finalPrice: hasOffer ? offer : normal
  };
};

const formatNumber = (num) => {
  return Number(num || 0).toLocaleString('es-MX', {
    style: 'currency',
    currency: 'MXN',
    minimumFractionDigits: 2
  });
};

const Stars = ({ value = 0 }) => {
  const rating = Number(value || 0);

  return (
    <span className="d-inline-flex align-items-center gap-1">
      {Array.from({ length: 5 }, (_, index) => {
        const filled = index < Math.floor(rating);
        const half = index < rating && !filled;

        return (
          <i
            key={index}
            className={`bi bi-star${filled ? '-fill' : half ? '-half' : ''}`}
            style={{
              fontSize: '0.85rem',
              color: filled || half ? '#f5b301' : '#d1d5db'
            }}
          />
        );
      })}
    </span>
  );
};

const styles = {
  productCard: {
    border: '1px solid #e6edf5',
    borderRadius: 22,
    overflow: 'hidden',
    boxShadow: '0 14px 30px rgba(15, 23, 42, 0.07)',
    height: '100%'
  },
  productImageBox: {
    height: 210,
    background: 'radial-gradient(circle at top, #ffffff 0%, #f6f9fc 55%, #eef4fa 100%)',
    display: 'flex',
    alignItems: 'center',
    justifyContent: 'center',
    overflow: 'hidden',
    cursor: 'pointer',
    position: 'relative',
    padding: 14
  },
  productImage: {
    width: '100%',
    height: '100%',
    objectFit: 'contain'
  },
  quickModalDialog: {
    borderRadius: 30,
    overflow: 'hidden',
    border: '0',
    boxShadow: '0 30px 90px rgba(15, 23, 42, 0.28)'
  },
  quickModalBody: {
    padding: 0,
    background: '#ffffff'
  },
  modalHeaderPro: {
    padding: '18px 22px',
    borderBottom: '1px solid #edf2f7',
    background: 'linear-gradient(135deg, #ffffff 0%, #f8fafc 100%)',
    display: 'flex',
    alignItems: 'center',
    justifyContent: 'space-between',
    gap: 14
  },
  closeBtnPro: {
    width: 42,
    height: 42,
    borderRadius: 16,
    border: '1px solid #dbe5ef',
    background: '#ffffff',
    color: '#0f172a',
    display: 'flex',
    alignItems: 'center',
    justifyContent: 'center',
    boxShadow: '0 10px 24px rgba(15, 23, 42, 0.08)'
  },
  modalImageArea: {
    background: 'radial-gradient(circle at top, #ffffff 0%, #f7fafc 45%, #edf4fb 100%)',
    minHeight: 560,
    position: 'relative',
    display: 'flex',
    alignItems: 'center',
    justifyContent: 'center',
    padding: 28
  },
  modalMainImage: {
    maxWidth: '100%',
    maxHeight: 480,
    objectFit: 'contain',
    cursor: 'zoom-in',
    filter: 'drop-shadow(0 24px 35px rgba(15, 23, 42, 0.16))'
  },
  thumbRail: {
    position: 'absolute',
    left: 18,
    top: 18,
    display: 'flex',
    flexDirection: 'column',
    gap: 10,
    zIndex: 3
  },
  thumb: {
    width: 64,
    height: 64,
    borderRadius: 16,
    objectFit: 'contain',
    background: '#ffffff',
    padding: 6,
    border: '1px solid #dbe5ef',
    cursor: 'pointer',
    boxShadow: '0 8px 18px rgba(15, 23, 42, 0.08)'
  },
  thumbActive: {
    border: '2px solid #205c98',
    boxShadow: '0 10px 24px rgba(32, 92, 152, 0.22)'
  },
  expandBadge: {
    position: 'absolute',
    right: 20,
    bottom: 20,
    border: 0,
    borderRadius: 999,
    background: '#001f34',
    color: '#fff',
    padding: '10px 15px',
    display: 'inline-flex',
    alignItems: 'center',
    gap: 8,
    fontWeight: 800,
    boxShadow: '0 18px 34px rgba(0, 31, 52, 0.28)'
  },
  detailPanel: {
    padding: '30px 30px 24px'
  },
  nameTitle: {
    color: '#0f172a',
    fontSize: '2rem',
    fontWeight: 900,
    lineHeight: 1.08,
    letterSpacing: '-0.035em',
    marginBottom: 10
  },
  smallDescription: {
    color: '#64748b',
    fontSize: '0.95rem',
    lineHeight: 1.55,
    marginBottom: 16
  },
  categoryPill: {
    display: 'inline-flex',
    alignItems: 'center',
    gap: 7,
    borderRadius: 999,
    padding: '8px 12px',
    fontSize: '0.78rem',
    fontWeight: 900,
    color: '#205c98',
    background: '#eef6ff',
    border: '1px solid #d6e9ff'
  },
  stockPill: {
    display: 'inline-flex',
    alignItems: 'center',
    gap: 6,
    borderRadius: 999,
    padding: '8px 12px',
    fontSize: '0.78rem',
    fontWeight: 900,
    color: '#198754',
    background: '#f0fdf4',
    border: '1px solid #bbf7d0'
  },
  pricePanel: {
    borderRadius: 24,
    padding: 18,
    background: 'linear-gradient(180deg, #f9fbfd 0%, #f2f6fb 100%)',
    border: '1px solid #e6edf5',
    marginBottom: 16
  },
  price: {
    color: '#001f34',
    fontSize: '2rem',
    fontWeight: 900,
    lineHeight: 1
  },
  oldPrice: {
    color: '#9ca3af',
    fontSize: '1rem',
    fontWeight: 700,
    textDecoration: 'line-through',
    marginLeft: 10
  },
  infoCard: {
    borderRadius: 22,
    background: '#ffffff',
    border: '1px solid #edf2f7',
    overflow: 'hidden',
    marginTop: 12
  },
  modalActionGrid: {
    display: 'grid',
    gridTemplateColumns: '1fr 1fr',
    gap: 10,
    marginTop: 16
  },
  modalBtn: {
    borderRadius: 999,
    fontWeight: 900,
    padding: '12px 14px',
    fontSize: '0.9rem'
  },
  viewerBackdrop: {
    background: 'rgba(2, 8, 23, 0.86)',
    backdropFilter: 'blur(4px)'
  },
  viewerShell: {
    position: 'relative',
    minHeight: '86vh',
    display: 'flex',
    alignItems: 'center',
    justifyContent: 'center',
    padding: '52px 18px 18px'
  },
  viewerClose: {
    position: 'absolute',
    top: 14,
    right: 18,
    zIndex: 5,
    border: '1px solid rgba(255,255,255,0.28)',
    background: 'rgba(255,255,255,0.95)',
    color: '#0f172a',
    borderRadius: 999,
    minWidth: 118,
    height: 42,
    padding: '0 16px',
    fontWeight: 900,
    display: 'inline-flex',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 8,
    boxShadow: '0 16px 40px rgba(0,0,0,0.35)'
  },
  viewerImage: {
    maxWidth: '96%',
    maxHeight: '82vh',
    objectFit: 'contain',
    borderRadius: 18,
    background: '#ffffff',
    boxShadow: '0 30px 90px rgba(0,0,0,0.55)'
  }
};

const ProductMiniCard = ({ product, onQuickView, onAddCart, onAddFavorite }) => {
  const images = getImages(product.img);
  const imgSrc = getImagenUrl(images[0]);
  const priceData = getPriceData(product);

  return (
    <div className="item">
      <Card className="m-2" style={styles.productCard}>
        <div style={styles.productImageBox} onClick={() => onQuickView(product)}>
          {priceData.hasOffer && (
            <Badge bg="danger" className="position-absolute top-0 start-0 m-3 rounded-pill">
              Oferta
            </Badge>
          )}

          <img
            src={imgSrc}
            style={styles.productImage}
            alt={product.nombre || product.descripcion || 'Producto'}
            onError={(event) => {
              event.currentTarget.src = getImagenUrl(DEFAULT_IMAGE);
            }}
          />
        </div>

        <Card.Body>
          <div className="text-small mb-1">
            <small className="text-muted fw-bold">{product.Categoria || 'Sin categoría'}</small>
          </div>

          <h2
            className="fs-6 mb-1"
            style={{ cursor: 'pointer', fontWeight: 900, color: '#0f172a' }}
            onClick={() => onQuickView(product)}
          >
            {product.nombre || 'Producto sin nombre'}
          </h2>

          <p
            className="text-muted mb-2"
            style={{
              fontSize: '0.82rem',
              minHeight: 38,
              display: '-webkit-box',
              WebkitLineClamp: 2,
              WebkitBoxOrient: 'vertical',
              overflow: 'hidden'
            }}
          >
            {product.descripcion || 'Sin descripción'}
          </p>

          <div className="d-flex align-items-center gap-2 mb-3">
            <Stars value={product.estrellas} />
            <span className="text-muted small">{product.Stock} disp.</span>
          </div>

          <div className="d-flex justify-content-between align-items-center gap-2 mt-3">
            <div>
              <span className="text-dark fw-bold">{formatNumber(priceData.finalPrice)}</span>
              {priceData.hasOffer && (
                <div className="text-decoration-line-through text-muted small">
                  {formatNumber(priceData.normal)}
                </div>
              )}
            </div>

            <div className="d-flex gap-2">
              <Button variant="primary" size="sm" onClick={() => onAddCart(product.id)}>
                <ShoppingCart size={15} />
              </Button>

              <Button variant="success" size="sm" onClick={() => onAddFavorite(product.id)}>
                <Heart size={15} />
              </Button>
            </div>
          </div>
        </Card.Body>
      </Card>
    </div>
  );
};

export const Inicio = ({
  data = [],
  setData,
  dataMasVendidos = [],
  dataNuevos = [],
  refrescarProductos,
  NumElementsCarrito = [],
  dataFiltrado = [],
  setMenu,
  ElementsGustos,
  NumElementsGustos,
  setClickProducto,
  acomodoCars,
  setAcomodoCards,
  setFiltros,
  filtros,
  setIdCard2,
  handleCloseQuickViewModal,
  handleShowQuickViewModal,
  showQuickViewModal,
  selectedProduct,
  selectedImage,
  setSelectedImage
}) => {
  const [idCard, setIdCard] = useState();
  const [notiCarrito, setNotiCarrito] = useState();
  const [activeNoti, setActiveNoti] = useState();
  const { user } = useContext(AuthContext);
  const idU = user?.id;
  const navigate = useNavigate();
  const location = useLocation();

  const [productosMasVendidosVista, setProductosMasVendidosVista] = useState(filtrarProductosActivos(dataMasVendidos || []));
  const [productosNuevosVista, setProductosNuevosVista] = useState(filtrarProductosActivos(dataNuevos || []));
  const [showImageViewer, setShowImageViewer] = useState(false);
  const [viewerImage, setViewerImage] = useState('');
  const [showAlert, setShowAlert] = useState(false);
  const [showOfferModal, setShowOfferModal] = useState(false);
  const [offerValue, setOfferValue] = useState('');
  const [textAlert, setTextAlert] = useState('');

  const selectedProductImages = getImages(selectedProduct?.img);
  const mainSelectedImage = selectedImage || selectedProductImages[0];
  const selectedPriceData = getPriceData(selectedProduct || {});

  const openImageViewer = (img) => {
    setViewerImage(img);
    setShowImageViewer(true);
  };

  const closeImageViewer = () => {
    setShowImageViewer(false);
    setViewerImage('');
  };

  const openQuickView = (product) => {
    const firstImage = getImages(product?.img)[0];

    if (typeof setSelectedImage === 'function') {
      setSelectedImage(firstImage);
    }

    if (typeof handleShowQuickViewModal === 'function') {
      handleShowQuickViewModal(product);
    }
  };

  const handleAddToCart = (idProduct) => {
    if (!idU) {
      navigate('/Login', { replace: true });
      return;
    }

    setIdCard2(idProduct);
    setShowAlert(true);
    setTextAlert('Producto agregado al carrito');

    setTimeout(() => {
      setShowAlert(false);
    }, 5000);
  };

  const handleAddToGustos = (idProduct) => {
    if (!idU) {
      navigate('/Login', { replace: true });
      return;
    }

    setIdCard(idProduct);
    setShowAlert(true);
    setTextAlert('Producto agregado a tu lista de deseos');

    setTimeout(() => {
      setShowAlert(false);
    }, 5000);
  };

  const handleShowOfferModal = () => setShowOfferModal(true);
  const handleCloseOfferModal = () => setShowOfferModal(false);

  const handleCreateOffer = () => {
    if (!selectedProduct?.id || !idU || !offerValue) return;

    fetch(`https://badgercore.cloud/MRO/Server/Correo.php?IP=${selectedProduct.id}&IU=${idU}&Oferta=${offerValue}`)
      .then(() => {
        setNotiCarrito('CorreoEnviado');
        setActiveNoti(true);
        setTimeout(() => setActiveNoti(false), 4000);
      })
      .catch((error) => {
        console.error('Error enviando oferta:', error);
      });

    handleCloseOfferModal();
    setOfferValue('');
  };

  const handleCreatePDF = () => {
    if (!selectedProduct?.id || !idU) {
      navigate('/Login', { replace: true });
      return;
    }

    window.open(`https://badgercore.cloud/MRO/Server/PDF.php?IP=${selectedProduct.id}&IU=${idU}`, '_blank');
  };

  const handleDownload = (PDF) => {
    if (!PDF || PDF === 'N/A') return;
    window.open(`${PDF_BASE_URL}${PDF}`, '_blank');
  };

  const responsive = {
    superLargeDesktop: { breakpoint: { max: 4000, min: 3000 }, items: 5 },
    desktop: { breakpoint: { max: 3000, min: 1024 }, items: 4 },
    tablet: { breakpoint: { max: 1024, min: 464 }, items: 2 },
    mobile: { breakpoint: { max: 464, min: 0 }, items: 1 }
  };

  const cargarProductosPantalla = async () => {
    try {
      if (refrescarProductos) {
        await refrescarProductos();
      }

      const [respuestaGeneral, respuestaNuevos, respuestaVendidos] = await Promise.allSettled([
        HTTP.get('/read'),
        HTTP.post('/ProductsNews'),
        HTTP.post('/ProductsVendidos')
      ]);

      const productosGenerales = respuestaGeneral.status === 'fulfilled'
        ? filtrarProductosActivos(respuestaGeneral.value.data)
        : [];

      const productosNuevos = respuestaNuevos.status === 'fulfilled'
        ? filtrarProductosActivos(respuestaNuevos.value.data)
        : [];

      const productosVendidos = respuestaVendidos.status === 'fulfilled'
        ? filtrarProductosActivos(respuestaVendidos.value.data)
        : [];

      if (productosGenerales.length > 0 && setData) {
        setData(productosGenerales);
      }

      setProductosNuevosVista(productosNuevos.length > 0 ? productosNuevos : productosGenerales);
      setProductosMasVendidosVista(productosVendidos.length > 0 ? productosVendidos : productosGenerales);
    } catch (error) {
      console.error('Error refrescando productos de inicio:', error);
    }
  };

  useEffect(() => {
    if (idCard !== undefined) {
      if (!idU) {
        navigate('/Login', { replace: true });
        return;
      }

      HTTP.post('/gustos', { idU, Num: idCard }).then((response) => {
        setNotiCarrito(response.data);
        setActiveNoti(true);
        setTimeout(() => setActiveNoti(false), 4000);

        if (typeof NumElementsGustos === 'function') NumElementsGustos();
        if (typeof ElementsGustos === 'function') ElementsGustos();
      });
    }
  }, [idCard]);

  useEffect(() => {
    if (typeof setMenu === 'function') setMenu(1);
    cargarProductosPantalla();
  }, [location.pathname]);

  useEffect(() => {
    const refrescar = () => cargarProductosPantalla();
    window.addEventListener(PRODUCTOS_ACTUALIZADOS_EVENT, refrescar);

    return () => {
      window.removeEventListener(PRODUCTOS_ACTUALIZADOS_EVENT, refrescar);
    };
  }, []);

  useEffect(() => {
    setProductosMasVendidosVista(filtrarProductosActivos(dataMasVendidos || []));
  }, [dataMasVendidos]);

  useEffect(() => {
    setProductosNuevosVista(filtrarProductosActivos(dataNuevos || []));
  }, [dataNuevos]);

  useEffect(() => {
    localStorage.setItem('AcomodoCards', JSON.stringify(acomodoCars));
  }, [acomodoCars]);

  return (
    <div className="contenedorIndex">
      <section className="mt-8">
        <Container>
          <Row>
            <Col>
              <div className="bg-light d-lg-flex justify-content-between align-items-center py-6 py-lg-3 px-8 text-center text-lg-start rounded">
                <div className="d-lg-flex align-items-center">
                  <img src="../assets/images/about/about-icons-1.svg" alt="" className="img-fluid" />
                  <div className="ms-lg-4">
                    <h1 className="fs-2 mb-1">Bienvenido a BA-MRO</h1>
                    <span>Descarga nuestra aplicación</span>
                  </div>
                </div>

                <div className="mt-3 mt-lg-0">
                  <Button variant="dark">Descargar MRO App</Button>
                </div>
              </div>
            </Col>
          </Row>
        </Container>
      </section>

      <section>
        <Container>
          <Row>
            <Col className="mt-6">
              <h3 className="mb-1 fw-bold">Productos más vendidos</h3>
            </Col>
          </Row>

          <Carousel responsive={responsive} infinite autoPlay autoPlaySpeed={3000} keyBoardControl customTransition="all .5" transitionDuration={500}>
            {productosMasVendidosVista.slice(0, 10).map((product) => (
              <ProductMiniCard
                key={product.id}
                product={product}
                onQuickView={openQuickView}
                onAddCart={handleAddToCart}
                onAddFavorite={handleAddToGustos}
              />
            ))}
          </Carousel>
        </Container>
      </section>

      <section>
        <Container>
          <Row>
            <Col className="mt-6">
              <h3 className="mb-1 fw-bold">Productos nuevos</h3>
            </Col>
          </Row>

          <Carousel responsive={responsive} infinite autoPlay autoPlaySpeed={3000} keyBoardControl customTransition="all .5" transitionDuration={500}>
            {productosNuevosVista.slice(0, 10).map((product) => (
              <ProductMiniCard
                key={product.id}
                product={product}
                onQuickView={openQuickView}
                onAddCart={handleAddToCart}
                onAddFavorite={handleAddToGustos}
              />
            ))}
          </Carousel>
        </Container>
      </section>

      <Modal
        show={showQuickViewModal}
        onHide={handleCloseQuickViewModal}
        size="xl"
        centered
        contentClassName="border-0"
        dialogClassName="modal-quick-product-pro"
      >
        {selectedProduct && (
          <Modal.Body style={styles.quickModalBody}>
            <div style={styles.modalHeaderPro}>
              <div>
                <h5 className="fw-bold mb-0">Vista rápida</h5>
                <div className="text-muted small">Detalles del producto seleccionado</div>
              </div>

              <button type="button" style={styles.closeBtnPro} onClick={handleCloseQuickViewModal} aria-label="Cerrar">
                <X size={19} />
              </button>
            </div>

            <Row className="g-0">
              <Col lg={6}>
                <div style={styles.modalImageArea}>
                  {selectedProductImages.length > 0 && (
                    <div style={styles.thumbRail}>
                      {selectedProductImages.map((imgSrc, index) => (
                        <img
                          key={index}
                          src={getImagenUrl(imgSrc)}
                          onClick={() => setSelectedImage(imgSrc)}
                          onDoubleClick={() => openImageViewer(getImagenUrl(imgSrc))}
                          alt="Producto"
                          title="Doble clic para ampliar"
                          style={{
                            ...styles.thumb,
                            ...(mainSelectedImage === imgSrc ? styles.thumbActive : {})
                          }}
                          onError={(event) => {
                            event.currentTarget.src = getImagenUrl(DEFAULT_IMAGE);
                          }}
                        />
                      ))}
                    </div>
                  )}

                  <img
                    src={getImagenUrl(mainSelectedImage)}
                    alt={selectedProduct.nombre || selectedProduct.descripcion || 'Producto'}
                    style={styles.modalMainImage}
                    onClick={() => openImageViewer(getImagenUrl(mainSelectedImage))}
                    onError={(event) => {
                      event.currentTarget.src = getImagenUrl(DEFAULT_IMAGE);
                    }}
                  />

                  <button
                    type="button"
                    style={styles.expandBadge}
                    onClick={() => openImageViewer(getImagenUrl(mainSelectedImage))}
                  >
                    <Maximize2 size={16} />
                    Ver grande
                  </button>
                </div>
              </Col>

              <Col lg={6}>
                <div style={styles.detailPanel}>
                  <div className="d-flex flex-wrap gap-2 mb-3">
                    <span style={styles.categoryPill}>
                      <Package size={14} />
                      {selectedProduct.Categoria || 'Sin categoría'}
                    </span>

                    <span style={styles.stockPill}>
                      <CheckCircle size={14} />
                      {selectedProduct.Stock || 0} en stock
                    </span>
                  </div>

                  <h2 style={styles.nameTitle}>
                    {selectedProduct.nombre || 'Producto sin nombre'}
                  </h2>

                  <p style={styles.smallDescription}>
                    {selectedProduct.descripcion || 'Sin descripción disponible.'}
                  </p>

                  <div className="mb-3 d-flex align-items-center gap-2 flex-wrap">
                    <Stars value={selectedProduct.estrellas} />
                    <span className="text-muted small">{Number(selectedProduct.estrellas || 0).toFixed(1)}</span>
                    <Badge bg="light" text="dark" className="rounded-pill border">
                      {getEstadoText(selectedProduct.Estado)}
                    </Badge>
                  </div>

                  <div style={styles.pricePanel}>
                    <div className="text-muted fw-bold small mb-1">Precio</div>
                    <span style={styles.price}>{formatNumber(selectedPriceData.finalPrice)}</span>
                    {selectedPriceData.hasOffer && (
                      <span style={styles.oldPrice}>{formatNumber(selectedPriceData.normal)}</span>
                    )}
                  </div>

                  {showAlert && (
                    <Alert variant="success" className="rounded-4 fw-bold mb-3">
                      {textAlert}
                    </Alert>
                  )}

                  <div style={styles.infoCard}>
                    <Table borderless responsive className="mb-0 table-compact">
                      <tbody>
                        <tr>
                          <td className="text-muted fw-bold">Marca/Fabricante:</td>
                          <td className="fw-bold">{selectedProduct.Marca || 'No especificado'}</td>
                        </tr>
                        <tr>
                          <td className="text-muted fw-bold">Código proveedor:</td>
                          <td className="fw-bold">{selectedProduct.CodigoProveedor || 'No especificado'}</td>
                        </tr>
                        <tr>
                          <td className="text-muted fw-bold">Peso aproximado:</td>
                          <td className="fw-bold">{selectedProduct.Peso || 'No especificado'}</td>
                        </tr>
                        <tr>
                          <td className="text-muted fw-bold">Estatus:</td>
                          <td className="fw-bold">{getEstatusText(selectedProduct.Estatus)}</td>
                        </tr>
                        <tr>
                          <td className="text-muted fw-bold">Tiempo de entrega:</td>
                          <td className="fw-bold">{selectedProduct.TempodeEntrega || 'No especificado'}</td>
                        </tr>
                        <tr>
                          <td className="text-muted fw-bold">Entrega si se agota:</td>
                          <td className="fw-bold">{selectedProduct.TempoDdeEntregaAgotado || 'No especificado'}</td>
                        </tr>
                        <tr>
                          <td className="text-muted fw-bold">Ficha técnica:</td>
                          <td>
                            {selectedProduct.PDF && selectedProduct.PDF !== 'N/A' ? (
                              <b
                                onClick={() => handleDownload(selectedProduct.PDF)}
                                className="text-danger"
                                style={{ textDecoration: 'underline', cursor: 'pointer' }}
                              >
                                {selectedProduct.PDF}
                              </b>
                            ) : (
                              <span className="text-muted">No disponible</span>
                            )}
                          </td>
                        </tr>
                      </tbody>
                    </Table>
                  </div>

                  <div style={styles.modalActionGrid}>
                    <Button variant="dark" style={styles.modalBtn} onClick={() => handleAddToCart(selectedProduct.id)}>
                      <ShoppingCart size={17} className="me-2" />
                      Carrito
                    </Button>

                    <Button variant="outline-success" style={styles.modalBtn} onClick={() => handleAddToGustos(selectedProduct.id)}>
                      <Heart size={17} className="me-2" />
                      Favorito
                    </Button>

                    <Button variant="primary" style={styles.modalBtn} onClick={handleShowOfferModal}>
                      <CreditCard size={17} className="me-2" />
                      Hacer oferta
                    </Button>

                    <Button variant="outline-secondary" style={styles.modalBtn} onClick={handleCreatePDF}>
                      <File size={17} className="me-2" />
                      Cotizar
                    </Button>
                  </div>
                </div>
              </Col>
            </Row>
          </Modal.Body>
        )}
      </Modal>

      <Modal
        show={showImageViewer}
        onHide={closeImageViewer}
        centered
        size="xl"
        contentClassName="bg-transparent border-0"
        backdropClassName="image-viewer-backdrop-pro"
      >
        <Modal.Body style={styles.viewerShell}>
          <button type="button" onClick={closeImageViewer} style={styles.viewerClose}>
            <X size={18} />
            Cerrar
          </button>

          {viewerImage && (
            <img src={viewerImage} alt="Vista ampliada" style={styles.viewerImage} />
          )}
        </Modal.Body>
      </Modal>

      <Modal show={showOfferModal} onHide={handleCloseOfferModal} centered>
        <Modal.Header closeButton>
          <Modal.Title className="fw-bold">Ofertar por el producto</Modal.Title>
        </Modal.Header>

        <Modal.Body>
          <Alert variant="light" className="border rounded-4">
            <Tag size={17} className="me-2" />
            Ingresa el monto que deseas ofrecer por este producto.
          </Alert>

          <Form>
            <Form.Group controlId="offerValue">
              <Form.Label className="fw-bold">Oferta</Form.Label>
              <Form.Control
                type="number"
                name="Oferta"
                value={offerValue}
                onChange={(e) => setOfferValue(e.target.value)}
                placeholder="Ejemplo: 1500"
                style={{ borderRadius: 14, padding: '11px 14px', fontWeight: 700 }}
              />
            </Form.Group>
          </Form>
        </Modal.Body>

        <Modal.Footer>
          <Button variant="outline-secondary" className="rounded-pill fw-bold px-4" onClick={handleCloseOfferModal}>
            Cancelar
          </Button>
          <Button variant="primary" className="rounded-pill fw-bold px-4" onClick={handleCreateOffer} disabled={!offerValue}>
            Ofertar
          </Button>
        </Modal.Footer>
      </Modal>

      <Noti notiCarrito={notiCarrito} activeNoti={activeNoti} />
      <Footer />
    </div>
  );
};
