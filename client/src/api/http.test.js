jest.mock('axios', () => ({
  create: jest.fn(() => ({
    interceptors: { response: { use: jest.fn() } },
  })),
}));

import { getErrorMessage, HTTP_OPTIONS } from './http';

describe('cliente HTTP', () => {
  it('usa cookies y un timeout finito', () => {
    expect(HTTP_OPTIONS).toMatchObject({
      timeout: 90000,
      withCredentials: true,
    });
  });

  it('prioriza el mensaje enviado por el servidor', () => {
    expect(getErrorMessage({
      response: { data: { message: 'Sesión expirada' } },
      message: 'Network Error',
    })).toBe('Sesión expirada');
  });

  it('tiene un mensaje seguro como último recurso', () => {
    expect(getErrorMessage({})).toBe('No fue posible completar la solicitud');
  });
});
