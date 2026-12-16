import { router, useLocalSearchParams } from 'expo-router';
import { useEffect, useState } from 'react';
import { ActivityIndicator, Alert, Button, Pressable, StyleSheet, Text, View } from 'react-native';
import { apiFetch } from '../utils/api';
import { Flashcard } from './index';

export default function StudyScreen() {
  const { deckName } = useLocalSearchParams<{ deckName: string }>();
  const [cards, setCards] = useState<Flashcard[]>([]);
  const [loading, setLoading] = useState(true);
  const [i, setI] = useState(0);
  const [show, setShow] = useState(false);

  useEffect(() => {
    apiFetch('/flashcards')
      .then((res) => {
        setCards(res.data.filter((c: Flashcard) => c.deck === deckName));
      })
      .catch((err) => Alert.alert('Error', err.message))
      .finally(() => setLoading(false));
  }, [deckName]);

  const handleToggleMastered = async () => {
    const current = cards[i];
    try {
      const res = await apiFetch(`/flashcards/${current.id}`, {
        method: 'PUT',
        body: JSON.stringify({ is_mastered: !current.is_mastered }),
      });
      const updated = [...cards];
      updated[i] = res.data;
      setCards(updated);
    } catch (err: any) {
      Alert.alert('Update Failed', err.message);
    }
  };

  const handleDelete = () => {
    const current = cards[i];
    Alert.alert('Delete Card', 'Remove this flashcard permanently?', [
      { text: 'Cancel', style: 'cancel' },
      {
        text: 'Delete',
        style: 'destructive',
        onPress: async () => {
          try {
            await apiFetch(`/flashcards/${current.id}`, { method: 'DELETE' });
            const remaining = cards.filter((c) => c.id !== current.id);
            if (!remaining.length) {
              router.back();
            } else {
              setCards(remaining);
              setI(0);
              setShow(false);
            }
          } catch (err: any) {
            Alert.alert('Delete Failed', err.message);
          }
        },
      },
    ]);
  };

  if (loading) return <View style={styles.c}><ActivityIndicator size="large" /></View>;
  if (!cards.length) return <View style={styles.c}><Text>Deck not found</Text></View>;

  const current = cards[i];

  return (
    <View style={styles.c}>
      <Text style={styles.sub}>
        Card {i + 1} of {cards.length} • {current.is_mastered ? '✅ Mastered' : '📖 Learning'}
      </Text>

      <Pressable style={styles.card} onPress={() => setShow(!show)}>
        <Text style={styles.label}>{show ? '💡 Answer' : '❓ Question'}</Text>
        <Text style={styles.text}>{show ? current.answer : current.question}</Text>
      </Pressable>

      <Button
        title={show ? 'Next Card' : 'Show Answer'}
        onPress={() => {
          if (!show) setShow(true);
          else {
            setShow(false);
            setI((i + 1) % cards.length);
          }
        }}
      />

      <View style={styles.actions}>
        <Button
          title={current.is_mastered ? 'Unmark Mastered' : 'Mark Mastered'}
          color="#16a34a"
          onPress={handleToggleMastered}
        />
        <Button title="Delete" color="#dc2626" onPress={handleDelete} />
      </View>
    </View>
  );
}

const styles = StyleSheet.create({
  c: { flex: 1, justifyContent: 'center', alignItems: 'center', padding: 20, backgroundColor: '#fff' },
  sub: { marginBottom: 15, color: '#64748b', fontWeight: '600' },
  card: { width: '100%', height: 190, backgroundColor: '#f1f5f9', justifyContent: 'center', alignItems: 'center', marginBottom: 20, borderRadius: 10, padding: 16 },
  label: { fontWeight: 'bold', color: '#64748b', marginBottom: 10 },
  text: { fontSize: 18, textAlign: 'center', color: '#0f172a' },
  actions: { flexDirection: 'row', gap: 14, marginTop: 24 },
});