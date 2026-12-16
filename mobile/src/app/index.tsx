import { router, useFocusEffect } from 'expo-router';
import * as SecureStore from 'expo-secure-store';
import { useCallback, useState } from 'react';
import {
  ActivityIndicator,
  Alert,
  Button,
  FlatList,
  Pressable,
  RefreshControl,
  StyleSheet,
  Text,
  View,
} from 'react-native';
import { apiFetch } from '../utils/api';

export interface Flashcard {
  id: number;
  deck: string;
  question: string;
  answer: string;
  is_mastered: boolean;
}

export default function HomeScreen() {
  const [cards, setCards] = useState<Flashcard[]>([]);
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);

  const loadCards = async (isRefresh = false) => {
    if (isRefresh) setRefreshing(true);
    else setLoading(true);

    try {
      const res = await apiFetch('/flashcards');
      setCards(res.data);
    } catch (err: any) {
      Alert.alert('Sync Error', err.message);
    } finally {
      setLoading(false);
      setRefreshing(false);
    }
  };

  useFocusEffect(
    useCallback(() => {
      loadCards();
    }, [])
  );

  const handleLogout = async () => {
    try {
      await apiFetch('/logout', { method: 'POST' });
    } catch {}
    await SecureStore.deleteItemAsync('auth_token');
    router.replace('/login');
  };

  const deckNames = Array.from(new Set(cards.map((c) => c.deck)));

  if (loading) {
    return (
      <View style={styles.center}>
        <ActivityIndicator size="large" color="#1e3a8a" />
        <Text style={{ marginTop: 10 }}>Loading decks from Laravel...</Text>
      </View>
    );
  }

  return (
    <View style={styles.container}>
      <View style={styles.headerRow}>
        <Text style={styles.title}>pili-pili:</Text>
        <Button title="+ New Card" onPress={() => router.push('/create')} />
      </View>

      <FlatList
        data={deckNames}
        keyExtractor={(item) => item}
        refreshControl={
          <RefreshControl refreshing={refreshing} onRefresh={() => loadCards(true)} />
        }
        ListEmptyComponent={
          <Text style={styles.empty}>No decks yet. Tap "+ New Card" to add your first flashcard!</Text>
        }
        renderItem={({ item }) => {
          const count = cards.filter((c) => c.deck === item).length;
          return (
            <Pressable
              style={styles.deckCard}
              onPress={() => router.push({ pathname: '/study', params: { deckName: item } })}
            >
              <Text style={styles.deckTitle}>{item}</Text>
              <Text style={styles.deckSub}>{count} card(s)</Text>
            </Pressable>
          );
        }}
      />

      <Button title="Logout" color="#dc2626" onPress={handleLogout} />
    </View>
  );
}

const styles = StyleSheet.create({
  container: { flex: 1, padding: 20, backgroundColor: '#fff' },
  center: { flex: 1, justifyContent: 'center', alignItems: 'center' },
  headerRow: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center', marginBottom: 16 },
  title: { fontSize: 20, fontWeight: 'bold' },
  deckCard: { padding: 18, backgroundColor: '#f1f5f9', borderRadius: 10, marginBottom: 12 },
  deckTitle: { fontSize: 18, fontWeight: 'bold', color: '#0f172a' },
  deckSub: { color: '#64748b', marginTop: 4 },
  empty: { textAlign: 'center', color: '#64748b', marginTop: 40 },
});