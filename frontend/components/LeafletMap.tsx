'use client';

import React, { useEffect, useRef, useState } from 'react';
import { HeatmapPoint } from '@/lib/types';
import { Crosshair, Layers, Locate, MapPin } from 'lucide-react';
import { toast } from 'react-toastify';
import { PAKISTAN_BOUNDS, isWithinPakistan } from '@/lib/geocoding';

interface LeafletMapProps {
  mode: 'heatmap' | 'markers' | 'picker' | 'preview';
  points?: HeatmapPoint[];
  selectedLocation?: { lat: number; lng: number } | null;
  onLocationSelect?: (lat: number, lng: number) => void;
  center?: [number, number];
  zoom?: number;
  height?: string;
  onMarkerClick?: (point: HeatmapPoint) => void;
  autoFitBounds?: boolean;
}

export default function LeafletMap({
  mode,
  points = [],
  selectedLocation,
  onLocationSelect,
  center = [24.8607, 67.0011], // Default Karachi
  zoom = 12,
  height = '500px',
  onMarkerClick,
  autoFitBounds = true,
}: LeafletMapProps) {
  const mapContainerRef = useRef<HTMLDivElement>(null);
  const mapInstanceRef = useRef<any>(null);
  const heatLayerRef = useRef<any>(null);
  const markersGroupRef = useRef<any>(null);
  const pickerMarkerRef = useRef<any>(null);
  const onLocationSelectRef = useRef(onLocationSelect);
  const isInternalInteractionRef = useRef<boolean>(false);
  const centerRef = useRef<[number, number]>(center);
  const zoomRef = useRef<number>(zoom);
  const pointsRef = useRef<HeatmapPoint[]>(points);
  const autoFitBoundsRef = useRef<boolean>(autoFitBounds);
  const activeLayerRef = useRef<'heatmap' | 'markers'>(
    mode === 'heatmap' ? 'heatmap' : 'markers'
  );
  const lastViewKeyRef = useRef<string>('');
  const [isLocating, setIsLocating] = useState<boolean>(false);
  const [activeLayer, setActiveLayer] = useState<'heatmap' | 'markers'>(
    mode === 'heatmap' ? 'heatmap' : 'markers'
  );

  useEffect(() => {
    onLocationSelectRef.current = onLocationSelect;
  }, [onLocationSelect]);

  useEffect(() => {
    centerRef.current = center;
    zoomRef.current = zoom;
  }, [center, zoom]);

  useEffect(() => {
    pointsRef.current = points;
  }, [points]);

  useEffect(() => {
    autoFitBoundsRef.current = autoFitBounds;
  }, [autoFitBounds]);

  useEffect(() => {
    activeLayerRef.current = activeLayer;
  }, [activeLayer]);

  useEffect(() => {
    async function initMap() {
      if (typeof window === 'undefined' || !mapContainerRef.current) return;

      const L = (await import('leaflet')).default;
      // Import leaflet css
      await import('leaflet/dist/leaflet.css');

      // Import leaflet.heat plugin if available
      try {
        await import('leaflet.heat');
      } catch (e) {
        console.warn('leaflet.heat load error', e);
      }

      // Fix default Leaflet icon paths
      delete (L.Icon.Default.prototype as any)._getIconUrl;
      L.Icon.Default.mergeOptions({
        iconRetinaUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon-2x.png',
        iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
        shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
      });

      if (!mapInstanceRef.current && mapContainerRef.current) {
        const initialCenter = selectedLocation
          ? [selectedLocation.lat, selectedLocation.lng]
          : centerRef.current;

        const map = L.map(mapContainerRef.current, {
          center: initialCenter as [number, number],
          zoom: zoomRef.current,
          scrollWheelZoom: true,
          maxBounds: [
            PAKISTAN_BOUNDS.southWest,
            PAKISTAN_BOUNDS.northEast,
          ],
          maxBoundsViscosity: 1.0,
          minZoom: 5,
        });
        lastViewKeyRef.current = `${initialCenter[0]},${initialCenter[1]},${zoomRef.current}`;

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          attribution: '&copy; OpenStreetMap contributors',
          maxZoom: 19,
        }).addTo(map);

        mapInstanceRef.current = map;
        markersGroupRef.current = L.layerGroup().addTo(map);

        // Click to place marker in 'picker' mode
        if (mode === 'picker') {
          map.on('click', (e: any) => {
            const { lat, lng } = e.latlng;
            if (!isWithinPakistan(lat, lng)) {
              toast.error('Location must be within Pakistan.');
              return;
            }
            isInternalInteractionRef.current = true;
            updatePickerMarker(lat, lng, L);
            if (onLocationSelectRef.current) {
              onLocationSelectRef.current(lat, lng);
            }
          });
        }
      }

      const map = mapInstanceRef.current;
      if (!map) return;

      // Render based on mode
      if (mode === 'picker' || mode === 'preview') {
        if (selectedLocation) {
          updatePickerMarker(selectedLocation.lat, selectedLocation.lng, L);
          map.setView([selectedLocation.lat, selectedLocation.lng], 14);
        }
      } else {
        renderPoints(L, autoFitBoundsRef.current);
      }
    }

    initMap();

    return () => {
      // Clean up map on unmount
      if (mapInstanceRef.current) {
        mapInstanceRef.current.remove();
        mapInstanceRef.current = null;
      }
    };
  }, []);

  // Update map center & zoom when center/zoom props change in heatmap or markers mode
  useEffect(() => {
    if (mapInstanceRef.current && (mode === 'heatmap' || mode === 'markers') && !autoFitBounds) {
      const viewKey = `${center[0]},${center[1]},${zoom}`;
      if (viewKey !== lastViewKeyRef.current) {
        lastViewKeyRef.current = viewKey;
        mapInstanceRef.current.setView(center, zoom, { animate: true });
      }
    }
  }, [center[0], center[1], zoom, mode, autoFitBounds]);

  // Update points when points or autoFitBounds change
  useEffect(() => {
    if (mapInstanceRef.current && (mode === 'heatmap' || mode === 'markers')) {
      import('leaflet').then((module) => {
        renderPoints(module.default, autoFitBounds);
      });
    }
  }, [points, autoFitBounds, mode]);

  // Re-render layer without resetting user's zoom when toggling heatmap/markers
  useEffect(() => {
    if (mapInstanceRef.current && (mode === 'heatmap' || mode === 'markers')) {
      import('leaflet').then((module) => {
        renderPoints(module.default, false);
      });
    }
  }, [activeLayer]);

  // Update picker marker and fly to coordinates when selectedLocation changes externally
  useEffect(() => {
    if (mapInstanceRef.current && (mode === 'picker' || mode === 'preview') && selectedLocation) {
      const map = mapInstanceRef.current;
      import('leaflet').then((module) => {
        updatePickerMarker(selectedLocation.lat, selectedLocation.lng, module.default);
      });

      // If change wasn't triggered by internal dragging or clicking, smoothly fly to new location
      if (!isInternalInteractionRef.current) {
        map.flyTo(
          [selectedLocation.lat, selectedLocation.lng],
          Math.max(map.getZoom() || 13, 15),
          { duration: 1.2 }
        );
      }
      isInternalInteractionRef.current = false;
    }
  }, [selectedLocation?.lat, selectedLocation?.lng, mode]);

  const updatePickerMarker = (lat: number, lng: number, L: any) => {
    const map = mapInstanceRef.current;
    if (!map) return;

    if (pickerMarkerRef.current) {
      pickerMarkerRef.current.setLatLng([lat, lng]);
    } else {
      const marker = L.marker([lat, lng], {
        draggable: mode === 'picker',
      }).addTo(map);

      if (mode === 'picker') {
        marker.on('dragstart', () => {
          isInternalInteractionRef.current = true;
        });
        marker.on('dragend', (e: any) => {
          isInternalInteractionRef.current = true;
          const pos = e.target.getLatLng();
          if (!isWithinPakistan(pos.lat, pos.lng)) {
            toast.error('Location must be within Pakistan.');
            if (selectedLocation) {
              marker.setLatLng([selectedLocation.lat, selectedLocation.lng]);
            }
            return;
          }
          if (onLocationSelectRef.current) {
            onLocationSelectRef.current(pos.lat, pos.lng);
          }
        });
      }

      pickerMarkerRef.current = marker;
    }
  };

  const renderPoints = (L: any, shouldFitBounds: boolean = autoFitBoundsRef.current) => {
    const map = mapInstanceRef.current;
    if (!map) return;

    const currentPoints = pointsRef.current;
    const currentLayer = activeLayerRef.current;

    // Clear existing markers
    if (markersGroupRef.current) {
      markersGroupRef.current.clearLayers();
    }

    // Remove old heat layer
    if (heatLayerRef.current) {
      map.removeLayer(heatLayerRef.current);
      heatLayerRef.current = null;
    }

    if (!currentPoints || currentPoints.length === 0) return;

    if (currentLayer === 'heatmap') {
      // Use L.heatLayer if available
      const heatCoords = currentPoints.map((p) => [p.lat, p.lng, p.intensity || 0.6]);

      if (typeof (L as any).heatLayer === 'function') {
        const heat = (L as any).heatLayer(heatCoords, {
          radius: 28,
          blur: 18,
          maxZoom: 16,
          gradient: {
            0.2: '#3b82f6', // blue
            0.4: '#10b981', // green
            0.6: '#f59e0b', // yellow/amber
            0.8: '#f97316', // orange
            1.0: '#ef4444', // red
          },
        }).addTo(map);
        heatLayerRef.current = heat;
      } else {
        // Fallback: colored radial circles
        currentPoints.forEach((p) => {
          const color =
            p.priority === 'Urgent' ? '#ef4444' : p.priority === 'High' ? '#f97316' : '#3b82f6';
          const circle = L.circleMarker([p.lat, p.lng], {
            radius: 12 + (p.upvotes_count || 0) * 1.5,
            fillColor: color,
            fillOpacity: 0.6,
            stroke: false,
          }).addTo(markersGroupRef.current);

          circle.bindPopup(`
            <div style="font-family: sans-serif; font-size: 12px; line-height: 1.4;">
              <strong style="font-size: 13px;">${p.title}</strong><br/>
              <span style="color: #6366f1;">#${p.tracking_number}</span> &bull; <span>${p.category}</span><br/>
              <span>Status: <b>${p.status}</b></span> &bull; <span>Votes: ${p.upvotes_count || 0}</span>
            </div>
          `);
        });
      }
    } else {
      // Regular / Marker Pins mode
      currentPoints.forEach((p) => {
        const marker = L.marker([p.lat, p.lng]).addTo(markersGroupRef.current);

        marker.on('click', () => {
          if (onMarkerClick) {
            onMarkerClick(p);
          }
        });

        const statusColor =
          p.status === 'Resolved'
            ? '#10b981'
            : p.status === 'In Progress'
            ? '#3b82f6'
            : '#f59e0b';

        const popupContent = `
          <div style="font-family: sans-serif; min-width: 200px; padding: 4px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
              <span style="font-size: 11px; font-weight: bold; color: #4f46e5;">#${p.tracking_number}</span>
              <span style="font-size: 11px; padding: 2px 6px; border-radius: 9999px; background: ${statusColor}22; color: ${statusColor}; font-weight: 600;">${p.status}</span>
            </div>
            <h4 style="margin: 4px 0 2px; font-size: 13px; font-weight: bold; color: #111;">${p.title}</h4>
            <div style="font-size: 11px; color: #555; margin-bottom: 6px;">
              <div>🏛️ ${p.department}</div>
              <div>🏷️ ${p.category}</div>
              ${p.address ? `<div>📍 ${p.address}</div>` : ''}
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #eee; padding-top: 6px; font-size: 11px;">
              <span>👍 ${p.upvotes_count || 0} Upvotes</span>
              <a href="/complaints/${p.id}" style="color: #4f46e5; font-weight: bold; text-decoration: none;">View Detail →</a>
            </div>
          </div>
        `;

        marker.bindPopup(popupContent);
      });
    }

    // Adjust view to fit points only when autoFitBounds is enabled
    if (shouldFitBounds && currentPoints.length > 0) {
      const group = new L.LatLngBounds(currentPoints.map((p) => [p.lat, p.lng]));
      map.fitBounds(group, { padding: [50, 50], maxZoom: 15 });
    }
  };

  const handleDetectLocation = () => {
    if (!navigator.geolocation) {
      toast.error('Geolocation is not supported by your browser.');
      return;
    }

    setIsLocating(true);
    navigator.geolocation.getCurrentPosition(
      (pos) => {
        setIsLocating(false);
        const { latitude, longitude } = pos.coords;

        if (!isWithinPakistan(latitude, longitude)) {
          toast.error('Location must be within Pakistan.');
          return;
        }

        if (mapInstanceRef.current) {
          mapInstanceRef.current.flyTo([latitude, longitude], 15, { duration: 1.2 });
          import('leaflet').then((module) => {
            updatePickerMarker(latitude, longitude, module.default);
          });
        }
        if (onLocationSelectRef.current) {
          onLocationSelectRef.current(latitude, longitude);
        }
        toast.success('Current location detected successfully!');
      },
      (err) => {
        setIsLocating(false);
        toast.error(`Location detection failed: ${err.message}.`);
      },
      { timeout: 10000, enableHighAccuracy: true }
    );
  };

  return (
    <div className="relative z-0 isolate w-full rounded-2xl overflow-hidden border border-border shadow-sm">
      {/* Map Layer Switcher (if explore mode) */}
      {(mode === 'heatmap' || mode === 'markers') && (
        <div className="absolute top-3 right-3 z-10 flex bg-white/95 dark:bg-zinc-900/95 backdrop-blur-md rounded-xl p-1 shadow-md border border-zinc-200 dark:border-zinc-800">
          <button
            onClick={() => setActiveLayer('heatmap')}
            className={`px-3 py-1.5 text-xs font-semibold rounded-lg flex items-center gap-1.5 transition-all ${
              activeLayer === 'heatmap'
                ? 'bg-indigo-600 text-white shadow-xs'
                : 'text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100'
            }`}
          >
            <Layers className="w-3.5 h-3.5" />
            Heatmap Density
          </button>
          <button
            onClick={() => setActiveLayer('markers')}
            className={`px-3 py-1.5 text-xs font-semibold rounded-lg flex items-center gap-1.5 transition-all ${
              activeLayer === 'markers'
                ? 'bg-indigo-600 text-white shadow-xs'
                : 'text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100'
            }`}
          >
            <MapPin className="w-3.5 h-3.5" />
            Incident Pins
          </button>
        </div>
      )}

      {/* Geolocation Button (if picker mode) */}
      {mode === 'picker' && (
        <div className="absolute top-3 right-3 z-10">
          <button
            type="button"
            onClick={handleDetectLocation}
            disabled={isLocating}
            className="flex items-center gap-2 px-3.5 py-2 bg-white dark:bg-zinc-900 text-indigo-600 dark:text-indigo-400 font-medium text-xs rounded-xl shadow-md border border-zinc-200 dark:border-zinc-800 hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-colors"
          >
            <Locate className={`w-4 h-4 ${isLocating ? 'animate-spin' : ''}`} />
            {isLocating ? 'Detecting...' : 'Detect My Location'}
          </button>
        </div>
      )}

      {mode === 'picker' && (
        <div className="absolute bottom-3 left-3 z-10 bg-white/90 dark:bg-zinc-900/90 backdrop-blur-xs px-3 py-1.5 rounded-lg text-xs text-zinc-600 dark:text-zinc-400 border border-zinc-200 dark:border-zinc-800 shadow-xs flex items-center gap-1.5">
          <Crosshair className="w-3.5 h-3.5 text-indigo-600" />
          Click or drag anywhere on the map to place the incident pin
        </div>
      )}

      <div ref={mapContainerRef} className="relative z-0 isolate" style={{ height, width: '100%' }} />
    </div>
  );
}
