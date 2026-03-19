import axios from 'axios'
import type {
  AxiosResponse,
  AxiosInstance,
  InternalAxiosRequestConfig,
  AxiosRequestConfig,
  AxiosError,
} from 'axios'

export class HttpClient {
  private axiosInstance: AxiosInstance

  constructor(baseURL: string = '') {
    this.axiosInstance = axios.create({
      baseURL: `${baseURL}/api/`,
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
    })

    // Setup request interceptors
    this.axiosInstance.interceptors.request.use(this.requestInterceptor.bind(this))

    // Setup response interceptors
    this.axiosInstance.interceptors.response.use(
      this.responseInterceptor.bind(this),
      this.responseErrorInterceptor.bind(this),
    )
  }

  private requestInterceptor(config: InternalAxiosRequestConfig): InternalAxiosRequestConfig {
    const token = localStorage.getItem('auth_token')
    if (token) {
      config.headers.Authorization = `Bearer ${token}`
    }
    return config
  }

  private responseInterceptor(response: AxiosResponse): AxiosResponse {
    return response
  }

  private responseErrorInterceptor(error: AxiosError<any>): Promise<AxiosError<any>> {
    if (error.response && error.response.status === 401) {
      // Clear token and user on 401
      localStorage.removeItem('auth_token')
      localStorage.removeItem('user')
      // Only redirect if not on login page
      if (!window.location.pathname.includes('/login')) {
        window.location.href = '/login'
      }
    }
    return Promise.reject(error)
  }

  public async get<T>(path: string, config?: AxiosRequestConfig): Promise<T> {
    const response: AxiosResponse<T> = await this.axiosInstance.get(path, config)
    return response.data
  }

  public async post<T>(url: string, data?: any, config?: AxiosRequestConfig): Promise<T> {
    const response: AxiosResponse<T> = await this.axiosInstance.post(url, data, config)
    return response.data
  }

  public async put<T>(url: string, data: any, config?: AxiosRequestConfig): Promise<T> {
    const response: AxiosResponse<T> = await this.axiosInstance.put(url, data, config)
    return response.data
  }

  public async delete<T>(url: string, config?: AxiosRequestConfig): Promise<T> {
    const response: AxiosResponse<T> = await this.axiosInstance.delete(url, config)
    return response.data
  }
}

export const httpClient = new HttpClient(import.meta.env.VITE_API_URL || 'http://localhost:8000')
