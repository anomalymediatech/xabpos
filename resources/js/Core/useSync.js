import { ref, watch, onMounted, onUnmounted } from 'vue';

export function useSync() {
  const isOnline = ref(navigator.onLine);
  const connectionType = ref(navigator.connection ? navigator.connection.effectiveType : 'unknown');
  
  const updateOnlineStatus = () => {
    isOnline.value = navigator.onLine;
    connectionType.value = navigator.connection ? navigator.connection.effectiveType : 'unknown';
  };
  
  onMounted(() => {
    window.addEventListener('online', updateOnlineStatus);
    window.addEventListener('offline', updateOnlineStatus);
    
    if ('connection' in navigator) {
      navigator.connection.addEventListener('change', updateOnlineStatus);
    }
  });
  
  onUnmounted(() => {
    window.removeEventListener('online', updateOnlineStatus);
    window.removeEventListener('offline', updateOnlineStatus);
    
    if ('connection' in navigator) {
      navigator.connection.removeEventListener('change', updateOnlineStatus);
    }
  });
  
  return {
    isOnline,
    connectionType
  };
}