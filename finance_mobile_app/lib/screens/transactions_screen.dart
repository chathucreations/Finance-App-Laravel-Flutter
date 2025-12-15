import 'package:flutter/material.dart';
import 'package:dio/dio.dart';

import '../api/api_client.dart';
import '../models/category.dart';
import '../models/transaction.dart';

class TransactionsScreen extends StatefulWidget {
  const TransactionsScreen({super.key});

  @override
  State<TransactionsScreen> createState() => _TransactionsScreenState();
}

class _TransactionsScreenState extends State<TransactionsScreen> {
  final ApiClient _api = ApiClient();
  List<TransactionModel> _transactions = [];
  List<Category> _categories = [];
  bool _loading = true;

  @override
  void initState() {
    super.initState();
    _loadAll();
  }

  Future<void> _loadAll() async {
    setState(() {
      _loading = true;
    });
    try {
      await Future.wait([_fetchCategories(), _fetchTransactions()]);
    } finally {
      if (mounted) {
        setState(() {
          _loading = false;
        });
      }
    }
  }

  Future<void> _fetchCategories() async {
    final response = await _api.dio.get('/categories');
    final List list = response.data as List;
    _categories =
        list.map((e) => Category.fromJson(e as Map<String, dynamic>)).toList();
  }

  Future<void> _fetchTransactions() async {
    try {
      final response = await _api.dio.get('/transactions');
      final body = response.data;

      List list;

      // Laravel paginated response: { data: [ ... ] }
      if (body is Map<String, dynamic> && body['data'] is List) {
        list = body['data'] as List;
      }
      // In case you ever change API to return a plain list
      else if (body is List) {
        list = body;
      } else {
        list = [];
      }

      _transactions = list
          .map((e) => TransactionModel.fromJson(e as Map<String, dynamic>))
          .toList();

      debugPrint('Loaded ${_transactions.length} transactions');
    } catch (e) {
      debugPrint('Error loading transactions: $e');
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Failed to load transactions')),
        );
      }
    }
  }

  Future<void> _showTransactionDialog({TransactionModel? transaction}) async {
    final formKey = GlobalKey<FormState>();
    String type = transaction?.type ?? 'income';
    final amountCtrl =
        TextEditingController(text: transaction?.amount.toString() ?? '');
    final noteCtrl = TextEditingController(text: transaction?.note ?? '');

    // resolve selected category from _categories (same instance as in dropdown)
    Category? selectedCategory;
    if (transaction?.category != null) {
      final int catId = transaction!.category!.id;
      try {
        selectedCategory =
            _categories.firstWhere((c) => c.id == catId);
      } catch (_) {
        selectedCategory = null;
      }
    }

    final result = await showDialog<bool>(
      context: context,
      builder: (_) => StatefulBuilder(
        builder: (context, setStateDialog) {
          // categories for the current type
          final availableCategories =
              _categories.where((c) => c.type == type).toList();

          // only keep selectedCategory if it exists in current list
          final Category? dropdownValue = availableCategories
                  .any((c) => c.id == selectedCategory?.id)
              ? selectedCategory
              : null;

          return AlertDialog(
            title: Text(
                transaction == null ? 'Add Transaction' : 'Edit Transaction'),
            content: Form(
              key: formKey,
              child: SingleChildScrollView(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    DropdownButtonFormField<String>(
                      value: type,
                      items: const [
                        DropdownMenuItem(value: 'income', child: Text('Income')),
                        DropdownMenuItem(
                            value: 'expense', child: Text('Expense')),
                      ],
                      onChanged: (v) {
                        setStateDialog(() {
                          type = v ?? 'income';
                          selectedCategory = null; // reset when type changes
                        });
                      },
                      decoration: const InputDecoration(labelText: 'Type'),
                    ),
                    DropdownButtonFormField<Category>(
                      value: dropdownValue,
                      items: availableCategories
                          .map(
                            (c) => DropdownMenuItem(
                              value: c,
                              child: Text(c.name),
                            ),
                          )
                          .toList(),
                      onChanged: (c) {
                        setStateDialog(() {
                          selectedCategory = c;
                        });
                      },
                      decoration: const InputDecoration(labelText: 'Category'),
                      validator: (v) => v == null ? 'Select category' : null,
                    ),
                    TextFormField(
                      controller: amountCtrl,
                      decoration: const InputDecoration(labelText: 'Amount'),
                      keyboardType: const TextInputType.numberWithOptions(
                          decimal: true),
                      validator: (v) =>
                          v == null || v.isEmpty ? 'Enter amount' : null,
                    ),
                    TextFormField(
                      controller: noteCtrl,
                      decoration: const InputDecoration(labelText: 'Note'),
                    ),
                  ],
                ),
              ),
            ),
            actions: [
              TextButton(
                onPressed: () => Navigator.pop(context, false),
                child: const Text('Cancel'),
              ),
              ElevatedButton(
                onPressed: () async {
                  if (!formKey.currentState!.validate()) return;

                  try {
                    final amount = double.tryParse(amountCtrl.text.trim()) ?? 0;
                    final data = {
                      'type': type,
                      'category_id': selectedCategory!.id,
                      'amount': amount,
                      'note': noteCtrl.text.trim().isEmpty
                          ? null
                          : noteCtrl.text.trim(),
                    };

                    if (transaction == null) {
                      await _api.dio.post('/transactions', data: data);
                    } else {
                      await _api.dio.put('/transactions/${transaction.id}',
                          data: data);
                    }

                    if (mounted) Navigator.pop(context, true);
                  } on DioException catch (e) {
                    debugPrint(
                        'Save transaction error: ${e.response?.data}');
                    if (mounted) {
                      ScaffoldMessenger.of(context).showSnackBar(
                        const SnackBar(content: Text('Save failed')),
                      );
                    }
                  }
                },
                child: const Text('Save'),
              ),
            ],
          );
        },
      ),
    );

    if (result == true) {
      _loadAll();
    }
  }

  Future<void> _deleteTransaction(TransactionModel transaction) async {
    final confirm = await showDialog<bool>(
      context: context,
      builder: (_) => AlertDialog(
        title: const Text('Delete Transaction'),
        content: Text(
            'Delete ${transaction.type} ${transaction.amount.toStringAsFixed(2)}?'),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context, false),
            child: const Text('Cancel'),
          ),
          ElevatedButton(
            onPressed: () => Navigator.pop(context, true),
            child: const Text('Delete'),
          ),
        ],
      ),
    );

    if (confirm != true) return;

    try {
      await _api.dio.delete('/transactions/${transaction.id}');
      _loadAll();
    } on DioException catch (e) {
      debugPrint('Delete transaction error: ${e.response?.data}');
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Delete failed')),
        );
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) {
      return const Center(child: CircularProgressIndicator());
    }

    return RefreshIndicator(
      onRefresh: _loadAll,
      child: ListView.builder(
        padding: const EdgeInsets.all(8),
        itemCount: _transactions.length + 1,
        itemBuilder: (context, index) {
          if (index == 0) {
            return ListTile(
              leading: const Icon(Icons.add),
              title: const Text('Add Transaction'),
              onTap: () => _showTransactionDialog(),
            );
          }

          final t = _transactions[index - 1];

          return Card(
            child: ListTile(
              title: Text(
                  '${t.type.toUpperCase()} - ${t.amount.toStringAsFixed(2)}'),
              subtitle: Text(
                  '${t.category?.name ?? '-'} • ${t.createdAt.toLocal().toString().substring(0, 16)}'
                  '${t.note != null && t.note!.isNotEmpty ? '\nNote: ${t.note}' : ''}'),
              isThreeLine: t.note != null && t.note!.isNotEmpty,
              trailing: Row(
                mainAxisSize: MainAxisSize.min,
                children: [
                  IconButton(
                    icon: const Icon(Icons.edit),
                    onPressed: () => _showTransactionDialog(transaction: t),
                  ),
                  IconButton(
                    icon: const Icon(Icons.delete),
                    onPressed: () => _deleteTransaction(t),
                  ),
                ],
              ),
            ),
          );
        },
      ),
    );
  }
}
