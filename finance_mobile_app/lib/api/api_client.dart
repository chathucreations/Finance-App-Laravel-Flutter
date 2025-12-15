import 'package:dio/dio.dart';

class ApiClient {
  ApiClient._internal() {
    _dio = Dio(
      BaseOptions(
        baseUrl: _baseUrl,
        connectTimeout: const Duration(seconds: 10),
        receiveTimeout: const Duration(seconds: 10),
        headers: {
          'Accept': 'application/json',
        },
      ),
    );
  }

  static final ApiClient _instance = ApiClient._internal();
  factory ApiClient() => _instance;

  late Dio _dio;

  // IMPORTANT: change this depending on where Laravel runs
  // Android emulator -> "http://10.0.2.2:8000/api"
  // iOS simulator   -> "http://127.0.0.1:8000/api"
  // Real device     -> "http://<your-lan-ip>:8000/api"
  static const String _baseUrl = 'http://192.168.1.179:8000/api';

  void setToken(String? token) {
    if (token == null) {
      _dio.options.headers.remove('Authorization');
    } else {
      _dio.options.headers['Authorization'] = 'Bearer $token';
    }
  }

  Dio get dio => _dio;
}
