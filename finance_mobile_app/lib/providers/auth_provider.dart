import 'package:flutter/material.dart';
import 'package:dio/dio.dart';

import '../api/api_client.dart';
import '../models/user.dart';

class AuthProvider extends ChangeNotifier {
  final ApiClient _apiClient = ApiClient();

  User? _user;
  String? _token;
  bool _loading = false;

  User? get user => _user;
  String? get token => _token;
  bool get isAuthenticated => _token != null;
  bool get isLoading => _loading;

  Future<bool> login({
    required String email,
    required String password,
    String deviceName = 'flutter_app',
  }) async {
    _loading = true;
    notifyListeners();

    try {
      final response = await _apiClient.dio.post('/login', data: {
        'email': email,
        'password': password,
        'device_name': deviceName,
      });

      final data = response.data as Map<String, dynamic>;
      _token = data['token'] as String?;
      final userJson = data['user'] as Map<String, dynamic>;
      _user = User.fromJson(userJson);

      _apiClient.setToken(_token);

      _loading = false;
      notifyListeners();
      return true;
    } on DioException catch (e) {
      _loading = false;
      notifyListeners();
      debugPrint('Login error: ${e.response?.data}');
      return false;
    } catch (e) {
      _loading = false;
      notifyListeners();
      debugPrint('Login error: $e');
      return false;
    }
  }

  void logout() {
    _token = null;
    _user = null;
    _apiClient.setToken(null);
    notifyListeners();
  }
}
