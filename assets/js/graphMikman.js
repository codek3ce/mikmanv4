var chart;
function requestDatta(interface) {
	$.ajax({
		url: 'inc/graph.php?interface='+interface,
		datatype: "json",
		success: function(data) {
			var midata = JSON.parse(data);
			if( midata.length > 0 ) {
				var TX=parseInt(midata[0].data);
				var RX=parseInt(midata[1].data);
				var x = (new Date()).getTime(); 
				shift=chart.series[0].data.length > 19;
				chart.series[0].addPoint([x, TX], true, shift);
				chart.series[1].addPoint([x, RX], true, shift);
				//
                var sizes = ['bps', 'kbps', 'Mbps', 'Gbps', 'Tbps'];
                if (TX == 0) {
                	var tx_data = '0 bps';
                }else{
	                var i = parseInt(Math.floor(Math.log(TX) / Math.log(1024)));
	                var tx_data = parseFloat((TX / Math.pow(1024, i)).toFixed(2)) + ' ' + sizes[i];
                }
                //
                if (RX == 0) {
                	var rx_data = '0 bps';
                }else{
	                var i = parseInt(Math.floor(Math.log(RX) / Math.log(1024)));
	                var rx_data = parseFloat((RX / Math.pow(1024, i)).toFixed(2)) + ' ' + sizes[i];
                }                    
				document.getElementById("graph-byte-tx").innerHTML=tx_data;
				document.getElementById("graph-byte-rx").innerHTML=rx_data;
			}
		},
		error: function(XMLHttpRequest, textStatus, errorThrown) { 
			console.error("Status: " + textStatus + " request: " + XMLHttpRequest); console.error("Error: " + errorThrown); 
		}       
	});
}	

$(document).ready(function() {

	Highcharts.theme = {
		colors: ["#20a8d8", "#f86c6b"],
		xAxis: {
			gridLineColor: '#c1c1c1',
			gridLineWidth: 1,
			labels: {
				style: {
					color: '#3E3E3E'
				}
			},

			lineColor: '#c1c1c1',
			tickColor: '#c1c1c1',
			title: {
				style: {
					color: '#3E3E3E',
					fontWeight: 'bold',
					fontSize: '12px',
					fontFamily: 'bold 16px "Trebuchet MS", Verdana, sans-serif, Roboto,"Seggoe UI"'

				}
			}
		},
		yAxis: {
			gridLineColor: '#c1c1c1',
			labels: {
				style: {
					color: '#3E3E3E'
				}
			},
			lineColor: '#c1c1c1',
			minorTickInterval: null,
			tickColor: '#c1c1c1',
			tickWidth: 1,
			title: {
				style: {
					color: '#3E3E3E',
					fontWeight: 'bold',
					fontSize: '12px',
					fontFamily: 'bold 16px "Trebuchet MS", Verdana, sans-serif, Roboto,"Seggoe UI"'
				}
			}
		},
		plotOptions: {
			series: {
				fillOpacity: 0.1
			}
		},
		tooltip: {
			backgroundColor: 'rgba(254, 254, 254, 0.75)',
			style: {
				color: '#3E3E3E'
			}
		},
		legend: {
			itemStyle: {
				font: '9pt Trebuchet MS, Verdana, sans-serif',
				color: '#3E3E3E'
			},
			itemHoverStyle: {
				color: '#20a8d8'
			},
			itemHiddenStyle: {
				color: '#E9EBEE'
			}
		},
		credits: {
			enabled: 0,
		}
	};
	
	var highchartsOptions = Highcharts.setOptions(Highcharts.theme);

	Highcharts.setOptions({
		global: {
			useUTC: false
		},
	});

	chart = new Highcharts.Chart({

		chart: {
			renderTo: 'graph',
			animation: Highcharts.svg,
			type: 'areaspline',
			events: {
				load: function () {
					setInterval(function () {
						requestDatta(document.getElementById("interface").value);
					}, 8000);
				}				
			}
		},
		title: {
		    text: '',
		    style: {
		        display: 'none'
		    }
		},
		subtitle: {
		    text: '',
		    style: {
		        display: 'none'
		    }
		},
		
		xAxis: {
			type: 'datetime',
			tickPixelInterval: 150,
			maxZoom: 20 * 1000,
		},
		yAxis: {
			minPadding: 0,
			maxPadding: 0,
			title: {
				text: '',
				margin: 0
			},
			labels: {
              formatter: function () {      
                var bytes = this.value;                          
                var sizes = ['bps', 'kbps', 'Mbps', 'Gbps', 'Tbps'];
                if (bytes == 0) return '0 bps';
                var i = parseInt(Math.floor(Math.log(bytes) / Math.log(1024)));
                return parseFloat((bytes / Math.pow(1024, i)).toFixed(2)) + ' ' + sizes[i];                    
              },
            },
		},
		tooltip: {
            formatter: function() {
            	var bytes = this.y;                          
                var sizes = ['bps', 'kbps', 'Mbps', 'Gbps', 'Tbps'];
                if (bytes == 0) return '0 bps';
                var i = parseInt(Math.floor(Math.log(bytes) / Math.log(1024)));
                return '<b>'+ this.series.name +'</b>'+': '+parseFloat((bytes / Math.pow(1024, i)).toFixed(2)) + ' ' + sizes[i]+'<br>';
            }
        },
		plotOptions: {
	        line: {
	            marker: {
	                enabled: false
	            }  
	        }
	    },
		series: [{
			name: 'Tx',
			data: [],
			marker: {symbol: 'circle'}
		}, {
			name: 'Rx',
			data: [],
			marker: {
            	marker : {symbol : 'circle'}
          	}
		}]
	});
});