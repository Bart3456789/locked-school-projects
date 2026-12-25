/*
 * Bar chart: total income next to total expenses.
 *
 * Draws the bar chart ("Vergelijking") on the "Inzichten" page (templates/pagecontroller/index.html.twig)
 * using the Chart.js library, which that template loads from a CDN before this file.
 *
 * How the data gets here:
 *  1. PageController::moneyFacts() asks the database for the user's total income and expenses.
 *  2. The template writes them into the canvas as  data-values="[2573,1573.59]".
 *  3. This script reads that attribute, turns it into an array and hands it to Chart.js.
 *
 * This file lives in assets/js/, so Symfony's AssetMapper serves it with a version
 * hash in the URL (e.g. bar-chart-96f0a71….js). When the file changes, the URL changes,
 * so browsers never keep using an old cached copy.
 */

// Wait until the whole HTML page has been read, so the <canvas> element exists.
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('bar-chart');

    // Not on this page (or the user has no data yet): nothing to draw.
    if (!ctx) return;

    // Read the colours from the CSS variables in public/css/app.css (:root), so the
    // chart always matches the site's (dark) theme. css('--income') returns e.g. "#4ade80".
    const styles = getComputedStyle(document.documentElement);
    const css = (name) => styles.getPropertyValue(name).trim();

    // Default font and text colour for every chart, matching the site's CSS.
    Chart.defaults.font.family = '"IBM Plex Sans", sans-serif';
    Chart.defaults.color = css('--mute');

    // What to draw: two values with a label and a colour each (green = income, red = expenses).
    const data = {
        labels: ['Inkomsten', 'Uitgaven'], //voeg hier de namen toe
        datasets: [{
            label: '',
            // ctx.dataset.values is the text of the data-values attribute, e.g. "[2573,1573.59]".
            // JSON.parse turns it into a real array: [income, expenses].
            data: JSON.parse(ctx.dataset.values),
            // Change these colours in app.css (--income / --expense), not here.
            backgroundColor: [css('--income'), css('--expense')],
            // Slightly rounded bar corners, and bars no wider than 72px on big screens.
            borderRadius: 6,
            maxBarThickness: 72
        }]
    };

    // How to draw it: chart type plus display options.
    const config = {
        type: 'bar',
        data: data,
        options: {
            // Fill the height of the surrounding .bb-chart-box (set in app.css)
            // instead of keeping a fixed width/height ratio.
            maintainAspectRatio: false,
            plugins: {
                // No legend: the labels under the bars already say what they are.
                legend: { display: false },
                // Text shown when hovering a bar, in Dutch money format: " € 2.573,00".
                tooltip: {
                    callbacks: {
                        label: (item) => ' € ' + item.parsed.y.toLocaleString('nl-NL', { minimumFractionDigits: 2 })
                    }
                }
            },
            // The axes: y (amounts) starts at € 0 with light grid lines and euro labels,
            // x (Inkomsten / Uitgaven) has no grid lines.
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: css('--line') },
                    ticks: { callback: (value) => '€ ' + value.toLocaleString('nl-NL') }
                },
                x: { grid: { display: false } }
            }
        }
    };

    // Create the chart; Chart.js draws it on the <canvas> and redraws it when the window resizes.
    new Chart(ctx, config);
});
