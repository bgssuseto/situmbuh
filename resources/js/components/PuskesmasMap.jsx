import React, { useEffect, useRef } from 'react';

export default function PuskesmasMap({ puskesmasList }) {
  const mapRef = useRef(null);
  const mapInstanceRef = useRef(null);

  useEffect(() => {
    if (!window.L || !mapRef.current) return;

    if (!mapInstanceRef.current) {
      // Default view around Kudus district (-6.81, 110.83)
      const map = window.L.map(mapRef.current).setView([-6.8125, 110.8350], 12);

      window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 18,
      }).addTo(map);

      mapInstanceRef.current = map;
    }

    const map = mapInstanceRef.current;

    // Clear existing markers if any
    map.eachLayer((layer) => {
      if (layer instanceof window.L.Marker) {
        map.removeLayer(layer);
      }
    });

    if (puskesmasList && puskesmasList.length > 0) {
      puskesmasList.forEach((pkm) => {
        if (pkm.latitude && pkm.longitude) {
          const customIcon = window.L.divIcon({
            className: 'custom-map-pin',
            html: `<div style="background:#0d9488; color:white; width:34px; height:34px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:bold; border:3px solid white; box-shadow: 0 4px 10px rgba(0,0,0,0.3);">🏥</div>`,
            iconSize: [34, 34],
            iconAnchor: [17, 17],
          });

          const popupContent = `
            <div style="font-family: sans-serif; padding: 4px;">
              <h4 style="margin: 0 0 6px 0; color: #0f766e; font-size: 15px;">${pkm.name}</h4>
              <p style="margin: 0 0 8px 0; font-size: 12px; color: #64748b;">Desa ${pkm.village}, Kec. ${pkm.district}</p>
              <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 6px 0;" />
              <div style="font-size: 12px; display: grid; gap: 4px;">
                <div>👶 Total Anak: <b>${pkm.total_children} anak</b></div>
                <div>⚖️ Status BBLR: <b>${pkm.bblr_count} anak</b></div>
                <div>🔴 Risk Stunting Tinggi: <span style="color:#be123c; font-weight:bold;">${pkm.high_risk_count} anak</span></div>
                <div>🟡 Risk Stunting Sedang: <span style="color:#b45309; font-weight:bold;">${pkm.medium_risk_count} anak</span></div>
              </div>
            </div>
          `;

          window.L.marker([pkm.latitude, pkm.longitude], { icon: customIcon })
            .addTo(map)
            .bindPopup(popupContent);
        }
      });
    }
  }, [puskesmasList]);

  return <div id="map-container" ref={mapRef} style={{ width: '100%', height: '420px' }}></div>;
}
