using System;
using System.Collections.Generic;
using System.Linq;
using System.Text;
using System.Windows;
using System.Windows.Controls;
using System.Windows.Data;
using System.Windows.Documents;
using System.Windows.Input;
using System.Windows.Media;
using System.Windows.Media.Imaging;
using System.Windows.Shapes;

namespace OdIgrackeDoRacunara
{
    /// <summary>
    /// Interaction logic for HelpWindowUsingCalculator.xaml
    /// </summary>
    public partial class HelpWindowUsingCalculator : Window
    {
        public HelpWindowUsingCalculator()
        {
            InitializeComponent();
        }

        private void ImageButton_Click(object sender, RoutedEventArgs e)
        {
            this.Close();
        }
    }
}
