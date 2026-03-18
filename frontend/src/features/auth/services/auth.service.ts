import { httpClient } from '../../../shared/http/http_client'

export class AuthService {
  async login(credentials: any) {
    const response = await httpClient.post<any>('login', credentials)
    return response
  }

  async logout() {
    await httpClient.post<any>('logout')
  }

  async checkAuthenticated() {
    return await httpClient.get<any>('me')
  }
}

export const authService = new AuthService()
