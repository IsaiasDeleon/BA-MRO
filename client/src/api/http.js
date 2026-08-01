import axios from 'axios';

const apiUrl = process.env.REACT_APP_API_URL || 'https://ba-mro.mx/Server/Data.php';

export const HTTP_OPTIONS = {
  baseURL: apiUrl,
  timeout: 90000,
  withCredentials: true,
  headers: { Accept: 'application/json' },
};

export const getErrorMessage = (error) =>
  error.response?.data?.message || error.message || 'No fue posible completar la solicitud';

export const HTTP = axios.create(HTTP_OPTIONS);

HTTP.interceptors.response.use(
  (response) => response,
  (error) => {
    const message = getErrorMessage(error);
    return Promise.reject(Object.assign(error, { userMessage: message }));
  }
);

export default HTTP;
