import { Stack, router, useSegments } from 'expo-router';
import { useEffect, useState } from 'react';
import { getToken } from '../utils/storage';

  

export default function RootLayout() {
  const [token, setToken] = useState<string | null>(null);
  const [ready, setReady] = useState(false);
  const segments = useSegments();

  useEffect(() => {
    getToken().then((savedToken) => {
      setToken(savedToken);
      setReady(true);
    });
  }, [segments]);

  useEffect(() => {
    if (!ready) return;
    const inAuthScreen = segments[0] === 'login' || segments[0] === 'register';

    if (!token && !inAuthScreen) {
      router.replace('/login');
    } else if (token && inAuthScreen) {
      router.replace('/');
    }
  }, [token, ready, segments]);

  return (
    <Stack>
      <Stack.Screen name="login" options={{ title: 'Login', headerShown: false }} />
      <Stack.Screen name="register" options={{ title: 'Create Account' }} />
      <Stack.Screen name="index" options={{ title: 'Flashcard Decks' }} />
      <Stack.Screen name="create" options={{ title: 'Add Flashcard' }} />
      <Stack.Screen name="study" options={{ title: 'Study Deck' }} />
    </Stack>
  );
}