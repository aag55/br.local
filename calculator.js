(function () {
    'use strict';

    var dataNode = document.getElementById('biorhythm-chart-data');
    var container = document.getElementById('biorhythm-chart');
    if (!dataNode || !container) {
        return;
    }

    var data;
    try {
        data = JSON.parse(dataNode.textContent);
    } catch (error) {
        return;
    }

    container.textContent = '';
    if (!Array.isArray(data) || data.length === 0) {
        return;
    }

    var namespace = 'http://www.w3.org/2000/svg';
    var width = 720;
    var height = 320;
    var margin = {top: 20, right: 20, bottom: 55, left: 45};
    var plotWidth = width - margin.left - margin.right;
    var plotHeight = height - margin.top - margin.bottom;
    var svg = document.createElementNS(namespace, 'svg');
    svg.setAttribute('viewBox', '0 0 ' + width + ' ' + height);
    svg.setAttribute('width', '100%');
    svg.setAttribute('height', String(height));

    function addElement(name, attributes, text) {
        var element = document.createElementNS(namespace, name);
        Object.keys(attributes).forEach(function (key) {
            element.setAttribute(key, attributes[key]);
        });
        if (typeof text !== 'undefined') {
            element.textContent = text;
        }
        svg.appendChild(element);
        return element;
    }

    function xPosition(index) {
        if (data.length === 1) {
            return margin.left + plotWidth / 2;
        }
        return margin.left + index / (data.length - 1) * plotWidth;
    }

    function yPosition(value) {
        return margin.top + (100 - value) / 100 * plotHeight;
    }

    [0, 50, 100].forEach(function (value) {
        var y = yPosition(value);
        addElement('line', {
            x1: margin.left,
            y1: y,
            x2: width - margin.right,
            y2: y,
            'class': 'chart-grid'
        });
        addElement('text', {
            x: margin.left - 8,
            y: y + 4,
            'text-anchor': 'end',
            'class': 'chart-axis-label'
        }, String(value));
    });

    var labelIndexes = data.length <= 6 ? data.map(function (row, index) {
        return index;
    }) : [0, Math.floor((data.length - 1) / 2), data.length - 1];
    labelIndexes.forEach(function (index) {
        var anchor = data.length > 1 && index === 0 ? 'start' : data.length > 1 && index === data.length - 1 ? 'end' : 'middle';
        addElement('text', {
            x: xPosition(index),
            y: height - 20,
            'text-anchor': anchor,
            'class': 'chart-axis-label'
        }, data[index].date);
    });

    [
        {key: 'physical', className: 'chart-physical'},
        {key: 'emotional', className: 'chart-emotional'},
        {key: 'intellectual', className: 'chart-intellectual'}
    ].forEach(function (series) {
        var points = data.map(function (row, index) {
            return xPosition(index) + ',' + yPosition(row[series.key]);
        }).join(' ');
        addElement('polyline', {
            points: points,
            'class': series.className
        });
    });

    container.appendChild(svg);
})();
