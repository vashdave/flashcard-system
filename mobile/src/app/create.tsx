import { router } from 'expo-router';
import { useState } from 'react';
import { Alert, Button, StyleSheet, Text, TextInput, View } from 'react-native';
import { apiFetch } from '../utils/api';

export default function CreateCardScreen() {
  const [deck, setDeck] = useState('');
  const [question, setQuestion] = useState('');
  const [answer, setAnswer] = useState('');
  const [submitting, setSubmitting] = useState(false);

  const handleSave = async () => {
    if (submitting) return;
    setSubmitting(true);

    try {
      await apiFetch('/flashcards', {
        method: 'POST',
        body: JSON.stringify({ deck, question, answer }),
      });
      Alert.alert('Saved', 'Flashcard synced with Laravel!');
      router.back();
    } catch (err: any) {
      Alert.alert('Validation Error', err.message);
    } finally {
      setSubmitting(false);
    }
  };

  return (
    <View style={styles.container}>
      <Text style={styles.label}>Deck Name</Text>
      <TextInput
        style={styles.input}
        placeholder="e.g., React Native, Expo Router"
        value={deck}
        onChangeText={setDeck}
      />

      <Text style={styles.label}>Question</Text>
      <TextInput
        style={styles.input}
        placeholder="Enter question"
        value={question}
        onChangeText={setQuestion}
      />

      <Text style={styles.label}>Answer</Text>
      <TextInput
        style={[styles.input, { height: 90 }]}
        placeholder="Enter answer"
        multiline
        value={answer}
        onChangeText={setAnswer}
      />

      <Button
        title={submitting ? 'Saving...' : 'Save Flashcard'}
        disabled={submitting}
        onPress={handleSave}
      />
    </View>
  );
}

const styles = StyleSheet.create({
  container: { flex: 1, padding: 20, backgroundColor: '#fff' },
  label: { fontWeight: 'bold', marginBottom: 6, color: '#0f172a' },
  input: { borderWidth: 1, borderColor: '#cbd5e1', borderRadius: 8, padding: 12, marginBottom: 16 },
});