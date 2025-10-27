<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Cuaca - OpenWeatherMap</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="left-panel">
            <div class="header">
                <h1>🌤️ WEATHER</h1>
                <p>Real-time Weather Information</p>
            </div>
            
            <form class="search-box" id="searchForm">
                <input type="text" 
                       id="cityInput"
                       placeholder="Enter city name..." 
                       required>
                <button type="submit">
                    <span>🔍</span>
                </button>
            </form>
            
            <div class="suggestions">
                <p class="suggest-title">QUICK ACCESS</p>
                <div class="city-buttons">
                    <button class="city-btn" onclick="searchCity('Jakarta')">Jakarta</button>
                    <button class="city-btn" onclick="searchCity('Medan')">Medan</button>
                    <button class="city-btn" onclick="searchCity('Surabaya')">Surabaya</button>
                    <button class="city-btn" onclick="searchCity('Bandung')">Bandung</button>
                    <button class="city-btn" onclick="searchCity('Bali')">Bali</button>
                    <button class="city-btn" onclick="searchCity('Yogyakarta')">Yogyakarta</button>
                    <button class="city-btn" onclick="searchCity('Makassar')">Makassar</button>
                    <button class="city-btn" onclick="searchCity('Palembang')">Palembang</button>
                </div>
            </div>
        </div>
        
        <div class="right-panel" id="weatherDisplay">
            <div class="empty-state">
                <div class="empty-icon">🌍</div>
                <h3>SEARCH FOR A CITY</h3>
                <p>Enter a city name to get real-time weather information</p>
            </div>
        </div>
    </div>
    
    <script>
        const API_KEY = 'f3316490cc8ed177515c6ad5733c165b';
        
        function searchCity(cityName) {
            document.getElementById('cityInput').value = cityName;
            getWeather(cityName);
        }
        
        document.getElementById('searchForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const city = document.getElementById('cityInput').value.trim();
            if (city) {
                getWeather(city);
            }
        });
        
        async function getWeather(city) {
            const display = document.getElementById('weatherDisplay');
            
            display.innerHTML = `
                <div class="loading">
                    <div class="loading-spinner"></div>
                    <p>Loading weather data...</p>
                </div>
            `;
            
            try {
                const response = await fetch(
                    `https://api.openweathermap.org/data/2.5/weather?q=${encodeURIComponent(city)}&appid=${API_KEY}&units=metric&lang=id`
                );
                
                const data = await response.json();
                
                if (data.cod === 200) {
                    displayWeather(data);
                } else if (data.cod === '404') {
                    display.innerHTML = `
                        <div class="error">
                            ❌ CITY NOT FOUND<br>
                            <span>Please check the spelling</span>
                        </div>
                    `;
                } else if (data.cod === 401) {
                    display.innerHTML = `
                        <div class="error">
                            ❌ API ERROR<br>
                            <span>Invalid API key</span>
                        </div>
                    `;
                } else {
                    display.innerHTML = `
                        <div class="error">
                            ❌ ERROR<br>
                            <span>Something went wrong</span>
                        </div>
                    `;
                }
            } catch (error) {
                display.innerHTML = `
                    <div class="error">
                        ❌ CONNECTION ERROR<br>
                        <span>Unable to connect to weather server</span>
                    </div>
                `;
            }
        }
        
        function displayWeather(data) {
            const temp = Math.round(data.main.temp);
            const feelsLike = Math.round(data.main.feels_like);
            const humidity = data.main.humidity;
            const windSpeed = Math.round(data.wind.speed * 3.6 * 10) / 10;
            const pressure = data.main.pressure;
            const description = data.weather[0].description;
            const icon = data.weather[0].icon;
            const cityName = data.name;
            const country = data.sys.country;
            
            const iconMap = {
                '01d': '☀️', '01n': '🌙',
                '02d': '⛅', '02n': '☁️',
                '03d': '☁️', '03n': '☁️',
                '04d': '☁️', '04n': '☁️',
                '09d': '🌧️', '09n': '🌧️',
                '10d': '🌦️', '10n': '🌧️',
                '11d': '⛈️', '11n': '⛈️',
                '13d': '❄️', '13n': '❄️',
                '50d': '🌫️', '50n': '🌫️'
            };
            
            const weatherIcon = iconMap[icon] || '🌤️';
            
            const display = document.getElementById('weatherDisplay');
            display.innerHTML = `
                <div class="weather-display">
                    <div class="location-info">
                        <div class="city-header">
                            <span class="location-icon">📍</span>
                            <div>
                                <h2>${cityName}</h2>
                                <p>${country}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="main-weather">
                        <div class="temp-display">
                            <div class="big-icon">${weatherIcon}</div>
                            <div class="temp-info">
                                <div class="temperature">${temp}°C</div>
                                <div class="description">${description}</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="weather-grid">
                        <div class="weather-item">
                            <div class="item-icon">🌡️</div>
                            <div class="item-info">
                                <div class="item-label">SUHU YANG DIRASAKAN</div>
                                <div class="item-value">${feelsLike}°C</div>
                            </div>
                        </div>
                        
                        <div class="weather-item">
                            <div class="item-icon">💧</div>
                            <div class="item-info">
                                <div class="item-label">KELEMBAPAN</div>
                                <div class="item-value">${humidity}%</div>
                            </div>
                        </div>
                        
                        <div class="weather-item">
                            <div class="item-icon">💨</div>
                            <div class="item-info">
                                <div class="item-label">KECEPATAN ANGIN</div>
                                <div class="item-value">${windSpeed} km/h</div>
                            </div>
                        </div>
                        
                        <div class="weather-item">
                            <div class="item-icon">🎚️</div>
                            <div class="item-info">
                                <div class="item-label">TEKANAN</div>
                                <div class="item-value">${pressure} hPa</div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }
    </script>
</body>
</html>